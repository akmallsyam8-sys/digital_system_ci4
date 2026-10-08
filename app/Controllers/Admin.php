<?php

namespace App\Controllers;

class Admin extends BaseController
{
    protected function requireRole(array $roles = ['admin'])
    {
        $session = session();
        if (!$session->get('login') || !in_array($session->get('role'), $roles)) {
            return redirect()->to('/login');
        }
        return null;
    }

    protected function requireAdmin()
    {
        return $this->requireRole(['admin']);
    }

    protected function requireAdminOrPustakawan()
    {
        return $this->requireRole(['admin', 'pustakawan']);
    }

    protected function requireAdminOrPendidikan()
    {
        return $this->requireRole(['admin', 'pendidikan']);
    }

    protected function handleGuruUpload()
    {
        $file = $this->request->getFile('gambar');
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return '';
        }

        if ($file->getSize() > 2 * 1024 * 1024) {
            session()->setFlashdata('error', 'Ukuran file maksimal 2MB');
            return '';
        }

        $ext = strtolower($file->getExtension() ?: 'jpg');
        $newName = time() . '_' . rand(100, 999) . '.' . $ext;

        $targetDir = FCPATH . 'uploads/guru';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $file->move($targetDir, $newName);

        return $newName;
    }

    protected function handleBukuUpload()
    {
        $file = $this->request->getFile('gambar');
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return '';
        }

        if ($file->getSize() > 2 * 1024 * 1024) {
            return '';
        }

        $ext = strtolower($file->getExtension() ?: 'jpg');
        $newName = time() . '_' . rand(100, 999) . '.' . $ext;

        $targetDir = FCPATH . 'uploads/buku';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $file->move($targetDir, $newName);

        return $newName;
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

        if ($file->getError() !== UPLOAD_ERR_OK) {
            return ['error' => 'Upload PDF gagal.'];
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

    protected function handleMadingUpload()
    {
        $file = $this->request->getFile('gambar');
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return '';
        }

        $ext = strtolower($file->getExtension() ?: '');
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($ext, $allowed, true)) {
            return ['error' => 'Format gambar tidak valid. Gunakan JPG, PNG, atau WEBP.'];
        }

        if ($file->getSize() > 2 * 1024 * 1024) {
            return ['error' => 'Ukuran maksimal gambar 2MB.'];
        }

        $newName = time() . '_' . rand(100, 999) . '.' . $ext;

        $targetDir = FCPATH . 'uploads/mading';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $file->move($targetDir, $newName);

        return $newName;
    }
}
