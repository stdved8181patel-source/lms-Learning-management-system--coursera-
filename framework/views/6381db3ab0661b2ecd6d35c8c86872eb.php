<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate - <?php echo e($certificate->course->title); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Inter:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: #f1f5f9;
            font-family: 'Inter', sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .actions {
            margin-bottom: 30px;
            display: flex;
            gap: 16px;
        }
        .actions a, .actions button {
            padding: 12px 28px;
            border-radius: 16px;
            font-weight: 800;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            cursor: pointer;
            text-decoration: none;
            border: none;
            transition: all 0.2s;
        }
        .btn-back {
            background: #f1f5f9;
            color: #64748b;
            border: 2px solid #e2e8f0;
        }
        .btn-back:hover { background: #e2e8f0; }
        .btn-print {
            background: #4f46e5;
            color: white;
            box-shadow: 0 8px 24px rgba(79,70,229,0.25);
        }
        .btn-print:hover { background: #4338ca; transform: translateY(-2px); }

        .certificate {
            width: 900px;
            min-height: 636px;
            background: white;
            border-radius: 0;
            position: relative;
            overflow: hidden;
            box-shadow: 0 25px 80px rgba(0,0,0,0.12);
        }

        .certificate-inner {
            padding: 60px;
            position: relative;
            z-index: 1;
            text-align: center;
            min-height: 636px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        /* Decorative borders */
        .border-design {
            position: absolute;
            inset: 12px;
            border: 3px solid #c7d2fe;
            border-radius: 4px;
            z-index: 0;
        }
        .border-design::before {
            content: '';
            position: absolute;
            inset: 6px;
            border: 1px solid #e0e7ff;
            border-radius: 2px;
        }

        /* Corner ornaments */
        .corner { position: absolute; width: 60px; height: 60px; z-index: 2; }
        .corner svg { width: 100%; height: 100%; }
        .corner-tl { top: 20px; left: 20px; }
        .corner-tr { top: 20px; right: 20px; transform: scaleX(-1); }
        .corner-bl { bottom: 20px; left: 20px; transform: scaleY(-1); }
        .corner-br { bottom: 20px; right: 20px; transform: scale(-1, -1); }

        /* Background gradient */
        .bg-gradient {
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 200px;
            background: linear-gradient(135deg, #eef2ff 0%, #faf5ff 50%, #fdf2f8 100%);
            z-index: 0;
        }

        .cert-icon { font-size: 48px; margin-bottom: 8px; }
        .cert-label {
            font-family: 'Inter', sans-serif;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: 0.35em;
            text-transform: uppercase;
            color: #6366f1;
            margin-bottom: 12px;
        }
        .cert-title {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            font-weight: 900;
            color: #1e1b4b;
            margin-bottom: 28px;
            line-height: 1.1;
        }
        .cert-presented {
            font-size: 13px;
            color: #94a3b8;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            margin-bottom: 8px;
        }
        .cert-name {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            font-weight: 700;
            color: #312e81;
            margin-bottom: 8px;
            border-bottom: 3px solid #c7d2fe;
            padding-bottom: 6px;
            display: inline-block;
        }
        .cert-course-label {
            font-size: 13px;
            color: #94a3b8;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            margin-top: 24px;
            margin-bottom: 8px;
        }
        .cert-course {
            font-family: 'Inter', sans-serif;
            font-size: 22px;
            font-weight: 800;
            color: #4f46e5;
            margin-bottom: 32px;
        }
        .cert-footer {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            width: 100%;
            margin-top: auto;
            padding-top: 24px;
        }
        .cert-footer-item {
            text-align: center;
            min-width: 160px;
        }
        .cert-footer-line {
            width: 160px;
            height: 1px;
            background: #cbd5e1;
            margin: 0 auto 8px;
        }
        .cert-footer-label {
            font-size: 10px;
            font-weight: 800;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.2em;
        }
        .cert-footer-value {
            font-size: 13px;
            font-weight: 700;
            color: #475569;
            margin-bottom: 4px;
        }
        .cert-code {
            font-size: 10px;
            color: #cbd5e1;
            font-weight: 700;
            letter-spacing: 0.1em;
            margin-top: 12px;
        }

        @media print {
            body { background: white; padding: 0; }
            .actions { display: none !important; }
            .certificate { box-shadow: none; }
        }
    </style>
</head>
<body>

    <div class="actions">
        <a href="<?php echo e(route('courses.show', $certificate->course)); ?>" class="btn-back">← Back to Course</a>
        <button onclick="downloadCertificate()" class="btn-print">⬇️ Download Certificate</button>
    </div>

    <!-- html2pdf library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        function downloadCertificate() {
            const certElement = document.querySelector('.certificate');
            const button = document.querySelector('.btn-print');
            const originalText = button.innerHTML;
            
            button.innerHTML = '⏳ Downloading...';
            button.disabled = true;

            const opt = {
                margin:       0,
                filename:     'certificate-<?php echo e($certificate->certificate_code); ?>.pdf',
                image:        { type: 'jpeg', quality: 1 },
                html2canvas:  { scale: 2, useCORS: true },
                jsPDF:        { unit: 'px', format: [900, 636], orientation: 'landscape' }
            };

            html2pdf().set(opt).from(certElement).save().then(() => {
                button.innerHTML = originalText;
                button.disabled = false;
            });
        }
    </script>

    <div class="certificate">
        <div class="bg-gradient"></div>
        <div class="border-design"></div>

        <!-- Corner ornaments -->
        <div class="corner corner-tl">
            <svg viewBox="0 0 60 60" fill="none"><path d="M0 0h60v6H6v54H0V0z" fill="#e0e7ff"/><circle cx="10" cy="10" r="4" fill="#c7d2fe"/></svg>
        </div>
        <div class="corner corner-tr">
            <svg viewBox="0 0 60 60" fill="none"><path d="M0 0h60v6H6v54H0V0z" fill="#e0e7ff"/><circle cx="10" cy="10" r="4" fill="#c7d2fe"/></svg>
        </div>
        <div class="corner corner-bl">
            <svg viewBox="0 0 60 60" fill="none"><path d="M0 0h60v6H6v54H0V0z" fill="#e0e7ff"/><circle cx="10" cy="10" r="4" fill="#c7d2fe"/></svg>
        </div>
        <div class="corner corner-br">
            <svg viewBox="0 0 60 60" fill="none"><path d="M0 0h60v6H6v54H0V0z" fill="#e0e7ff"/><circle cx="10" cy="10" r="4" fill="#c7d2fe"/></svg>
        </div>

        <div class="certificate-inner">
            <div class="cert-icon">🎓</div>
            <div class="cert-label">Certificate of Completion</div>
            <div class="cert-title">Certificate of Achievement</div>

            <div class="cert-presented">This is proudly presented to</div>
            <div class="cert-name"><?php echo e($certificate->user->name); ?></div>

            <div class="cert-course-label">For successfully completing the course</div>
            <div class="cert-course"><?php echo e($certificate->course->title); ?></div>

            <div class="cert-footer">
                <div class="cert-footer-item">
                    <div class="cert-footer-value"><?php echo e($certificate->issued_at ? \Carbon\Carbon::parse($certificate->issued_at)->format('F d, Y') : 'N/A'); ?></div>
                    <div class="cert-footer-line"></div>
                    <div class="cert-footer-label">Date Issued</div>
                </div>
                <div class="cert-footer-item">
                    <div class="cert-footer-value"><?php echo e($certificate->certificate_code); ?></div>
                    <div class="cert-footer-line"></div>
                    <div class="cert-footer-label">Certificate ID</div>
                </div>
                <div class="cert-footer-item">
                    <div class="cert-footer-value">LMS Platform</div>
                    <div class="cert-footer-line"></div>
                    <div class="cert-footer-label">Issuing Authority</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/certificates/show.blade.php ENDPATH**/ ?>