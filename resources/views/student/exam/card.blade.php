<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Peserta Ujian - {{ $student->name }}</title>
    @php
        $branding = $branding ?? app(\App\Services\BrandingService::class)->getBranding();
        $cardInst = $exam->institution ?? \App\Models\Institution::first();
        $cardInstName = $cardInst?->name ?: $branding['institution_name'];
        $cardLogoUrl = $cardInst?->logo_url ?: $branding['logo_url'];
        $docService = app(\App\Services\DocumentConfigService::class);
        $doc = $docService->getSettings($cardInst);
        $assessmentType = (string) ($exam->assessment_type ?: 'academic');
        $cardTpl = $docService->getExamCardTemplate($assessmentType);
        $rulesService = app(\App\Services\ExamRulesService::class);
        $deliveryMode = $exam->getDeliveryMode($participant->session);
        $deliveryMeta = $rulesService->deliveryModeMeta($deliveryMode);
        $cardRules = $rulesService->rulesForExam($exam, $participant->session, $cardTpl['custom_rules'] ?? null);

        $scheme = request()->getScheme() ?: 'https';
        $studentHost = config('cbt.student_domain', 'ujian.tesloka.test');
        $studentIdent = $student->identity_number ?? $student->username;
        $qrPayload = $scheme . '://' . $studentHost . '/ujian/login?u=' . urlencode($studentIdent);
        if (! empty($participant->session?->token)) {
            $qrPayload .= '&token=' . urlencode($participant->session->token);
        }
    @endphp
    <style>
        @font-face {
            font-family: 'Sora';
            src: url('/assets/fonts/sora.ttf') format('truetype');
            font-weight: 100 900;
            font-style: normal;
            font-display: swap;
        }
        :root {
            --card-primary: {{ $cardTpl['primary_color'] }};
            --card-accent: {{ $cardTpl['accent_color'] }};
        }
        @page {
            size: A4 portrait;
            margin: 15mm 20mm;
        }
        *, *::before, *::after {
            box-sizing: border-box;
        }
        body {
            font-family: 'Sora', system-ui, -apple-system, sans-serif;
            color: var(--card-primary);
            background: #f8fafc;
            margin: 0;
            padding: 0;
            font-size: 10pt;
        }
        .no-print {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 800px;
            margin: 0 auto 20px auto;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .btn-print {
            background: var(--card-accent);
            color: #ffffff;
            border: none;
            padding: 8px 18px;
            font-size: 12.5px;
            font-weight: 700;
            border-radius: 6px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: inherit;
        }
        .doc-viewport-container {
            width: 100%;
            box-sizing: border-box;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            padding: 12px 6px 28px;
            display: flex;
            justify-content: center;
        }
        .card-wrapper {
            width: 100%;
            max-width: 720px;
            margin: 0 auto;
            background: #ffffff;
            border: 2px solid var(--card-primary);
            border-top: 7px solid var(--card-accent);
            border-radius: 8px;
            padding: 22px 24px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
            box-sizing: border-box;
            @if($assessmentType === 'certification_language')
                background-image: radial-gradient(circle at top right, rgba(20, 187, 166, 0.06), transparent 42%);
            @elseif($assessmentType === 'certification_competency')
                border-style: solid;
                box-shadow: inset 0 0 0 2px rgba(79, 70, 229, 0.08), 0 4px 12px rgba(15, 23, 42, 0.08);
            @elseif($assessmentType === 'tryout')
                border-style: dashed;
                border-top-style: solid;
            @endif
        }
        .header {
            border-bottom: 1.5px solid #e2e8f0;
            padding-bottom: 12px;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
        }
        .card-title-block {
            text-align: center;
            margin-bottom: 16px;
            border-bottom: 1px dashed #cbd5e1;
            padding-bottom: 10px;
        }
        .type-pill {
            display: inline-block;
            background: var(--card-accent);
            color: #ffffff;
            font-size: 7.5pt;
            font-weight: 700;
            letter-spacing: 0.9px;
            text-transform: uppercase;
            padding: 2px 10px;
            border-radius: 999px;
            margin-bottom: 6px;
        }
        .card-title {
            font-size: 13.5pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--card-primary);
            margin: 0;
        }
        .card-subtitle {
            font-size: 8.5pt;
            color: #64728b;
            margin-top: 2px;
            font-weight: 500;
        }
        .main-content {
            display: flex;
            gap: 20px;
            margin-bottom: 16px;
        }
        .photo-box {
            width: 110px;
            height: 142px;
            border: 1.5px solid #cbd5e1;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #64728b;
            font-size: 9pt;
            border-radius: 6px;
            flex-shrink: 0;
            overflow: hidden;
        }
        .photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .info-table {
            flex: 1;
            border-collapse: collapse;
            font-size: 9.5pt;
        }
        .info-table td {
            padding: 4px 4px;
            vertical-align: top;
        }
        .info-table td.label {
            width: 34%;
            color: #64728b;
            font-weight: 500;
        }
        .info-table td.colon {
            width: 14px;
            text-align: center;
            color: #64728b;
        }
        .info-table td.val {
            font-weight: 600;
            color: var(--card-primary);
        }
        .schedule-box {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-left: 3.5px solid var(--card-accent);
            border-radius: 6px;
            padding: 12px;
            margin-bottom: 14px;
        }
        .schedule-box h4 {
            margin: 0 0 8px 0;
            font-size: 9pt;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--card-primary);
        }
        .rules-box {
            font-size: 8pt;
            color: #475569;
            line-height: 1.45;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
            margin-bottom: 14px;
        }
        .rules-box ol {
            margin: 4px 0;
            padding-left: 18px;
        }
        .rules-box li {
            margin-bottom: 3px;
        }
        .card-footer-note {
            font-size: 7.8pt;
            color: var(--card-primary);
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 5px;
            padding: 6px 10px;
            margin-bottom: 10px;
            font-weight: 600;
        }
        .footer-signs {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 12px;
            font-size: 9pt;
            gap: 16px;
        }
        .sign-col {
            width: 42%;
            text-align: center;
            position: relative;
        }
        .sign-gap {
            height: 54px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .qr-verify-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
        }
        .qr-verify-box {
            width: 66px;
            height: 66px;
            border: 1px solid #cbd5e1;
            padding: 2px;
            background: #ffffff;
            border-radius: 4px;
        }
        .qr-verify-box svg {
            width: 100%;
            height: 100%;
            display: block;
        }
        @media screen and (max-width: 820px) {
            .doc-viewport-container {
                justify-content: flex-start;
                padding: 8px 4px;
            }
            .card-wrapper {
                margin: 0;
                flex-shrink: 0;
                padding: 14px;
            }
            body {
                padding: 10px 8px;
            }
            .no-print {
                padding: 10px 14px;
                flex-direction: column;
                align-items: stretch;
                gap: 8px;
                margin-bottom: 12px;
            }
            .btn-print {
                width: 100%;
                justify-content: center;
            }
            .main-content {
                flex-direction: column;
                align-items: center;
                gap: 12px;
            }
        }
        @media print {
            body {
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .no-print {
                display: none !important;
            }
            .doc-viewport-container {
                padding: 0 !important;
                display: block !important;
                overflow: visible !important;
            }
            .card-wrapper {
                box-shadow: none !important;
                border-color: var(--card-primary) !important;
                border-top-color: var(--card-accent) !important;
                padding: 15px !important;
                max-width: 100% !important;
                margin: 0 !important;
            }
        }
    </style>
    @vite(['resources/js/app.js'])
</head>
<body>
    <div class="no-print">
        <div>
            <a href="{{ route('student.exam.index') }}" style="color: #64728b; text-decoration: none; font-size: 13px;">&larr; Kembali ke Daftar Ujian</a>
            <div style="font-size: 11px; color: #94a3b8; margin-top: 2px;">{{ $cardTpl['title'] }} ({{ $cardTpl['label'] }})</div>
        </div>
        <button onclick="window.print()" class="btn-print">
            <i data-lucide="printer" style="width: 16px; height: 16px;"></i>
            Cetak Kartu Ujian (PDF)
        </button>
    </div>

    <div class="doc-viewport-container">
        <div class="card-wrapper">
            <!-- HEADER KOP: Logo Institusi Saja -->
            <div class="header">
                <img src="{{ $cardLogoUrl }}" alt="{{ $cardInstName }}" style="width: auto; height: auto; max-height: 46px; max-width: 240px; object-fit: contain; flex-shrink: 0;">
            </div>

            <div class="card-title-block">
                <span class="type-pill">{{ $cardTpl['badge_label'] }}</span>
                <div class="card-title">{{ $cardTpl['title'] }}</div>
                @if(!empty($cardTpl['subtitle']))
                    <div class="card-subtitle">{{ $cardTpl['subtitle'] }}</div>
                @endif
            </div>

            <div class="main-content">
                <div style="display: flex; flex-direction: column; gap: 8px; align-items: center;">
                    <div class="photo-box">
                        <img src="{{ $student->photo_url }}" alt="{{ $student->name }}">
                    </div>
                    <div style="font-family: monospace; font-size: 7.5pt; text-align: center; border: 1px solid #cbd5e1; padding: 4px; border-radius: 4px; background: #f8fafc; width: 110px;">
                        <div style="font-weight: 700; color: var(--card-accent);">TOKEN VERIFIKASI</div>
                        <div style="font-size: 8.5pt; letter-spacing: 1px;">{{ strtoupper(substr(md5($participant->id . $exam->title), 0, 8)) }}</div>
                    </div>
                </div>

                <table class="info-table">
                    <tr>
                        <td class="label">Nama Lengkap</td>
                        <td class="colon">:</td>
                        <td class="val" style="font-size: 10.5pt;">{{ $student->name }}</td>
                    </tr>
                    <tr>
                        <td class="label">Nomor Induk / NIM</td>
                        <td class="colon">:</td>
                        <td class="val" style="font-family: monospace;">{{ $student->identity_number ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Username Login</td>
                        <td class="colon">:</td>
                        <td class="val" style="font-family: monospace;">{{ $student->username }}</td>
                    </tr>
                    <tr>
                        <td class="label">Mata Pelajaran</td>
                        <td class="colon">:</td>
                        <td class="val">{{ $exam->subject->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Nama Ujian</td>
                        <td class="colon">:</td>
                        <td class="val">{{ $exam->title }}</td>
                    </tr>
                    <tr>
                        <td class="label">Mode Pelaksanaan</td>
                        <td class="colon">:</td>
                        <td class="val">{{ $deliveryMeta['label'] }}</td>
                    </tr>
                    <tr>
                        <td class="label">Nomor Kursi</td>
                        <td class="colon">:</td>
                        <td class="val" style="color: var(--card-accent); font-weight: 800; font-size: 10.5pt;">{{ $participant->seat_number ?? '-' }}</td>
                    </tr>
                </table>
            </div>

            <div class="schedule-box">
                <h4>Jadwal &amp; Lokasi Pelaksanaan Sesi:</h4>
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; font-size: 9pt;">
                    <div>
                        <span style="color: #64728b; display: block; font-size: 8pt;">Sesi Ujian:</span>
                        <strong>{{ $participant->session->name ?? 'Sesi Ujian' }}</strong>
                    </div>
                    <div>
                        <span style="color: #64728b; display: block; font-size: 8pt;">Ruang Ujian:</span>
                        <strong>{{ $participant->session->room->name ?? ($deliveryMode === 'online' ? 'Daring (Online)' : 'Ruang Ujian') }}</strong>
                    </div>
                    <div>
                        <span style="color: #64728b; display: block; font-size: 8pt;">Waktu Mulai:</span>
                        <strong>{{ $participant->session->start_time?->format('d M Y, H:i') ?? '-' }} WIB</strong>
                    </div>
                </div>
            </div>

            <div class="rules-box">
                <strong>TATA TERTIB PESERTA UJIAN ({{ strtoupper($deliveryMeta['short_label']) }}):</strong>
                <ol>
                    @foreach($cardRules as $ruleItem)
                        <li><strong>{{ $ruleItem['title'] }}:</strong> {{ $ruleItem['body'] }}</li>
                    @endforeach
                </ol>
            </div>

            @if(!empty($cardTpl['footer_note']))
                <div class="card-footer-note">
                    Catatan Khusus: {{ $cardTpl['footer_note'] }}
                </div>
            @endif

            <div class="footer-signs">
                <div class="sign-col">
                    <div>Tanda Tangan Peserta,</div>
                    <div class="sign-gap"></div>
                    <div style="font-weight: 700; text-decoration: underline;">{{ $student->name }}</div>
                    <div style="font-size: 8pt; color: #64728b;">NIM: {{ $student->identity_number ?? '-' }}</div>
                </div>

                <div class="qr-verify-wrap">
                    <div class="qr-verify-box" title="Scan QR Verifikasi &amp; Login">
                        {!! \App\Services\QrCodeService::svg($qrPayload, 60) !!}
                    </div>
                    <span style="font-size: 7pt; color: #64728b;">QR Login Ujian</span>
                </div>

                <div class="sign-col">
                    <div>{{ ($doc['city'] !== '' ? $doc['city'] . ', ' : '') . now()->translatedFormat('d F Y') }}</div>
                    <div>{{ $doc['secondary_title'] ?: 'Ketua Panitia Ujian' }},</div>
                    <div class="sign-gap">
                        @if($doc['stamp_url'])
                            <img src="{{ $doc['stamp_url'] }}" alt="Cap Stempel" style="position: absolute; left: 8px; top: -6px; width: 64px; height: 64px; object-fit: contain; opacity: 0.85; pointer-events: none;">
                        @endif
                        @if($doc['secondary_signature_url'])
                            <img src="{{ $doc['secondary_signature_url'] }}" alt="TTD Panitia" style="max-height: 50px; max-width: 140px; object-fit: contain; position: relative; z-index: 1;">
                        @endif
                    </div>
                    <div style="font-weight: 700; text-decoration: underline;">{{ $doc['secondary_name'] ?: '( ............................................ )' }}</div>
                    <div style="font-size: 8pt; color: #64728b;">NIP. {{ $doc['secondary_nip'] ?: '....................................' }}</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
