<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InboxController extends Controller
{
    private function connect()
    {
        $host       = env('MAIL_IMAP_HOST', 'imap.gmail.com');
        $port       = env('MAIL_IMAP_PORT', 993);
        $encryption = env('MAIL_IMAP_ENCRYPTION', 'ssl');
        $username   = env('MAIL_IMAP_USERNAME');
        $password   = env('MAIL_IMAP_PASSWORD');

        $mailbox = "{" . $host . ":" . $port . "/imap/" . $encryption . "/novalidate-cert}INBOX";
        $imap = @imap_open($mailbox, $username, $password, 0, 1);

        if (!$imap) {
            throw new \Exception(imap_last_error() ?: 'Gagal terhubung ke IMAP. Periksa konfigurasi dan App Password.');
        }

        return $imap;
    }

    public function index(Request $request)
    {
        try {
            $imap  = $this->connect();
            $limit = (int) $request->get('limit', 30);
            $totalMsgs = imap_num_msg($imap);

            if ($totalMsgs === 0) {
                imap_close($imap);
                return response()->json(['success' => true, 'emails' => [], 'total' => 0]);
            }

            $start  = max(1, $totalMsgs - $limit + 1);
            $msgNos = range($totalMsgs, $start);

            $emails = [];
            foreach ($msgNos as $msgNo) {
                $overview = imap_fetch_overview($imap, $msgNo, 0);
                if (!$overview) continue;
                $ov = $overview[0];

                $subject  = isset($ov->subject)  ? $this->decodeStr($ov->subject)  : '(Tanpa Subjek)';
                $fromRaw  = isset($ov->from)      ? $this->decodeStr($ov->from)     : '—';
                $fromName = $fromRaw;
                $fromEmail = $fromRaw;

                if (preg_match('/^(.*?)\s*<([^>]+)>$/', $fromRaw, $m)) {
                    $fromName  = trim($m[1], ' "\'') ?: $m[2];
                    $fromEmail = $m[2];
                } elseif (filter_var($fromRaw, FILTER_VALIDATE_EMAIL)) {
                    $fromName  = $fromRaw;
                    $fromEmail = $fromRaw;
                }

                $preview   = '';
                $structure = imap_fetchstructure($imap, $msgNo);
                $plainPart = $this->findPlainPart($structure);
                if ($plainPart !== null) {
                    $raw     = $plainPart === 0
                        ? imap_body($imap, $msgNo, FT_PEEK)
                        : imap_fetchbody($imap, $msgNo, $plainPart, FT_PEEK);
                    $preview = mb_substr(strip_tags($this->decodePart($raw, $structure)), 0, 120);
                }

                $emails[] = [
                    'uid'             => $ov->uid,
                    'msgno'           => $msgNo,
                    'from_name'       => $fromName,
                    'from_email'      => $fromEmail,
                    'subject'         => $subject,
                    'preview'         => $preview,
                    'date'            => isset($ov->date) ? date('Y-m-d H:i:s', strtotime($ov->date)) : '',
                    'is_seen'         => isset($ov->seen) && $ov->seen,
                    'has_attachments' => $this->hasAttachments($structure),
                ];
            }

            imap_close($imap);
            return response()->json(['success' => true, 'emails' => $emails, 'total' => count($emails)]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function show(Request $request, $uid)
    {
        try {
            $imap  = $this->connect();
            $msgNo = imap_msgno($imap, $uid);

            if (!$msgNo) {
                imap_close($imap);
                return response()->json(['success' => false, 'message' => 'Email tidak ditemukan.'], 404);
            }

            imap_setflag_full($imap, $msgNo, '\\Seen');

            $header    = imap_rfc822_parse_headers(imap_fetchheader($imap, $msgNo));
            $structure = imap_fetchstructure($imap, $msgNo);

            $subject   = isset($header->subject) ? $this->decodeStr($header->subject) : '(Tanpa Subjek)';

            $fromName  = '—';
            $fromEmail = '—';
            if (!empty($header->from)) {
                $f = $header->from[0];
                $fromEmail = $f->mailbox . '@' . ($f->host ?? '');
                $fromName  = isset($f->personal) ? $this->decodeStr($f->personal) : $fromEmail;
            }

            $toList = [];
            if (!empty($header->to)) {
                foreach ($header->to as $t) {
                    $toList[] = $t->mailbox . '@' . ($t->host ?? '');
                }
            }

            $date = isset($header->date) ? date('Y-m-d H:i:s', strtotime($header->date)) : '';

            $body      = '';
            $plainPart = $this->findPlainPart($structure);
            $htmlPart  = $this->findHtmlPart($structure);

            if ($plainPart !== null) {
                $raw  = $plainPart === 0 ? imap_body($imap, $msgNo) : imap_fetchbody($imap, $msgNo, $plainPart);
                $body = $this->decodePart($raw, $structure, $plainPart);
            } elseif ($htmlPart !== null) {
                $raw  = $htmlPart === 0 ? imap_body($imap, $msgNo) : imap_fetchbody($imap, $msgNo, $htmlPart);
                $body = strip_tags($this->decodePart($raw, $structure, $htmlPart));
            }

            $attachments = $this->getAttachments($imap, $msgNo, $structure);
            imap_close($imap);

            return response()->json([
                'success'     => true,
                'uid'         => $uid,
                'from_name'   => $fromName,
                'from_email'  => $fromEmail,
                'to'          => implode(', ', $toList),
                'subject'     => $subject,
                'body'        => $body,
                'date'        => $date,
                'attachments' => $attachments,
            ]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    private function decodeStr($str)
    {
        if (!$str) return '';
        $decoded = imap_mime_header_decode($str);
        $result  = '';
        foreach ($decoded as $part) {
            $charset = strtolower($part->charset ?? 'utf-8');
            $text    = $part->text;
            if ($charset !== 'default' && $charset !== 'utf-8') {
                $text = mb_convert_encoding($text, 'UTF-8', $charset);
            }
            $result .= $text;
        }
        return $result;
    }

    private function decodePart($body, $structure, $partNo = null)
    {
        $part = ($partNo !== null && $partNo !== 0) ? $this->getPart($structure, $partNo) : $structure;
        $enc  = $part->encoding ?? 0;

        if ($enc === 3)      $body = base64_decode($body);
        elseif ($enc === 4)  $body = quoted_printable_decode($body);

        $charset = 'UTF-8';
        if (!empty($part->parameters)) {
            foreach ($part->parameters as $p) {
                if (strtolower($p->attribute) === 'charset') {
                    $charset = strtoupper($p->value);
                    break;
                }
            }
        }
        if ($charset !== 'UTF-8') {
            $body = mb_convert_encoding($body, 'UTF-8', $charset);
        }
        return $body;
    }

    private function getPart($structure, $partNo)
    {
        $parts   = explode('.', $partNo);
        $current = $structure;
        foreach ($parts as $p) {
            $idx = (int)$p - 1;
            if (isset($current->parts[$idx])) $current = $current->parts[$idx];
        }
        return $current;
    }

    private function findPlainPart($structure, $prefix = '')
    {
        if (!isset($structure->parts)) {
            if (($structure->type ?? 0) === 0 && strtolower($structure->subtype ?? '') === 'plain') return 0;
            return null;
        }
        foreach ($structure->parts as $i => $part) {
            $no = $prefix ? $prefix . '.' . ($i + 1) : (string)($i + 1);
            if (($part->type ?? 0) === 0 && strtolower($part->subtype ?? '') === 'plain') return $no;
            if (isset($part->parts)) { $found = $this->findPlainPart($part, $no); if ($found !== null) return $found; }
        }
        return null;
    }

    private function findHtmlPart($structure, $prefix = '')
    {
        if (!isset($structure->parts)) {
            if (($structure->type ?? 0) === 0 && strtolower($structure->subtype ?? '') === 'html') return 0;
            return null;
        }
        foreach ($structure->parts as $i => $part) {
            $no = $prefix ? $prefix . '.' . ($i + 1) : (string)($i + 1);
            if (($part->type ?? 0) === 0 && strtolower($part->subtype ?? '') === 'html') return $no;
            if (isset($part->parts)) { $found = $this->findHtmlPart($part, $no); if ($found !== null) return $found; }
        }
        return null;
    }

    private function hasAttachments($structure)
    {
        if (!isset($structure->parts)) return false;
        foreach ($structure->parts as $part) {
            if (strtolower($part->disposition ?? '') === 'attachment') return true;
            if (isset($part->parts) && $this->hasAttachments($part)) return true;
        }
        return false;
    }

    private function getAttachments($imap, $msgNo, $structure, $prefix = '')
    {
        $attachments = [];
        if (!isset($structure->parts)) return $attachments;
        foreach ($structure->parts as $i => $part) {
            $no = $prefix ? $prefix . '.' . ($i + 1) : (string)($i + 1);
            if (strtolower($part->disposition ?? '') === 'attachment') {
                $filename = '(lampiran)';
                if (!empty($part->dparameters)) {
                    foreach ($part->dparameters as $dp) {
                        if (strtolower($dp->attribute) === 'filename') { $filename = $this->decodeStr($dp->value); break; }
                    }
                }
                if (!empty($part->parameters)) {
                    foreach ($part->parameters as $p) {
                        if (strtolower($p->attribute) === 'name') { $filename = $this->decodeStr($p->value); break; }
                    }
                }
                $attachments[] = [
                    'name' => $filename,
                    'size' => $part->bytes ?? 0,
                    'type' => strtolower(($part->subtype ?? 'octet-stream')),
                ];
            }
            if (isset($part->parts)) {
                $attachments = array_merge($attachments, $this->getAttachments($imap, $msgNo, $part, $no));
            }
        }
        return $attachments;
    }
}