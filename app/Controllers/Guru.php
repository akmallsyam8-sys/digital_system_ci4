<?php

namespace App\Controllers;

class Guru extends BaseController
{
    protected function requireGuru()
    {
        $session = session();
        if (!$session->get('login') || $session->get('role') !== 'guru') {
            return redirect()->to(base_url('login'));
        }
        return null;
    }

    protected function handleEbookCoverUpload()
    {
        $file = $this->request->getFile('cover');
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return '';
        }

        $ext = strtolower($file->getExtension() ?: 'jpg');
        $newName = time() . '_' . rand(100, 999) . '.' . $ext;

        $targetDir = FCPATH . 'uploads/ebook/cover';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $file->move($targetDir, $newName);

        return $newName;
    }

    protected function handleEbookPdfUpload(): array
    {
        $file = $this->request->getFile('file_pdf');
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return [];
        }

        $ext = strtolower($file->getExtension() ?: '');
        if ($ext !== 'pdf') {
            return ['error' => 'File harus PDF.'];
        }

        if ($file->getSize() > 20 * 1024 * 1024) {
            return ['error' => 'Ukuran maksimal 20MB.'];
        }

        $newName = time() . '_' . rand(100, 999) . '.pdf';

        $targetDir = FCPATH . 'uploads/ebook/file';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $file->move($targetDir, $newName);

        return [
            'name' => $newName,
            'size' => $file->getSize(),
        ];
    }

    protected function handlePdfUpload(): array
    {
        $file = $this->request->getFile('file_pdf');
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return [];
        }

        $ext = strtolower($file->getExtension() ?: '');
        if ($ext !== 'pdf') {
            return ['error' => 'File harus format PDF'];
        }

        if ($file->getSize() > 20 * 1024 * 1024) {
            return ['error' => 'Ukuran maksimal 20MB'];
        }

        $newName = time() . '_' . rand(100, 999) . '.pdf';

        $targetDir = FCPATH . 'uploads/pdf/file';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $file->move($targetDir, $newName);

        return [
            'name' => $newName,
            'size' => $file->getSize(),
        ];
    }
}
