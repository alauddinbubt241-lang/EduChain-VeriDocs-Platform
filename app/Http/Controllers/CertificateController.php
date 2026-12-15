<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificateController extends Controller
{
    public function verify(string $code)
    {
        $document = Document::with('user', 'reviewer')
            ->where('verification_code', $code)
            ->where('status', 'approved')
            ->firstOrFail();

        return view('certificates.verify', compact('document'));
    }

    public function download(Request $request, Document $document)
    {
        abort_unless($document->status === 'approved', 404);

        abort_unless(
            $request->user()->role !== 'student' ||
            $document->user_id === $request->user()->id,
            403
        );

        abort_unless($document->verification_code, 404);

        $verifyUrl = route(
            'certificates.verify',
            $document->verification_code
        );

        $qrCode = new QrCode(
            data: $verifyUrl,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 240,
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
            foregroundColor: new Color(0, 0, 0),
            backgroundColor: new Color(255, 255, 255)
        );

        $writer = new PngWriter();
        $qr = $writer->write($qrCode);

        $qrData = base64_encode($qr->getString());

        $pdf = Pdf::loadView('certificates.pdf', [
            'document' => $document->load('user'),
            'verifyUrl' => $verifyUrl,
            'qrData' => $qrData,
        ])->setPaper('a4', 'landscape');

        return $pdf->download(
            'EduChain-Certificate-' .
            $document->verification_code . '.pdf'
        );
    }
}
