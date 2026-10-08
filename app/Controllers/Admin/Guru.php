<?php

namespace App\Controllers\Admin;

use App\Models\GuruModel;
use CodeIgniter\HTTP\ResponseInterface;

class Guru extends \App\Controllers\Admin
{
    public function index()
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        return view('admin/guru');
    }

    public function action()
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $guruModel = new GuruModel();
        $aksi = $this->request->getPost('aksi') ?? $this->request->getGet('aksi');

        if ($aksi === 'tambah') {
            $nip = trim((string) $this->request->getPost('nip'));
            $nama = trim((string) $this->request->getPost('nama'));
            $password = trim((string) $this->request->getPost('password'));
            $uid = trim((string) $this->request->getPost('uid_kartu'));

            $gambar = $this->handleGuruUpload();

            $guruModel->saveGuru(0, [
                'nip' => $nip,
                'nama' => $nama,
                'password' => $password,
                'uid_kartu' => $uid,
                'gambar' => $gambar,
            ]);

            return redirect()->to('/admin/guru');
        }

        if ($aksi === 'edit') {
            $id = (int) $this->request->getPost('id');
            $nip = trim((string) $this->request->getPost('nip'));
            $nama = trim((string) $this->request->getPost('nama'));
            $password = trim((string) $this->request->getPost('password'));
            $uid = trim((string) $this->request->getPost('uid_kartu'));

            $old = $guruModel->select('gambar')->find($id);
            $gambarBaru = $this->handleGuruUpload();

            $data = [
                'nip' => $nip,
                'nama' => $nama,
                'password' => $password,
                'uid_kartu' => $uid,
            ];

            if ($gambarBaru !== '') {
                $data['gambar'] = $gambarBaru;
                if (!empty($old['gambar'])) {
                    $oldPath = FCPATH . 'uploads/guru/' . $old['gambar'];
                    if (is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }
            }

            $guruModel->saveGuru($id, $data);

            return redirect()->to('/admin/guru');
        }

        if ($aksi === 'hapus') {
            $id = (int) $this->request->getGet('id');
            $old = $guruModel->select('gambar')->find($id);

            if (!empty($old['gambar'])) {
                $oldPath = FCPATH . 'uploads/guru/' . $old['gambar'];
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            $guruModel->deleteById($id);

            return redirect()->to('/admin/guru');
        }

        return redirect()->to('/admin/guru');
    }

    public function data(): ResponseInterface
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $guruModel = new GuruModel();
        $keyword = trim((string) $this->request->getGet('keyword'));

        $rows = $guruModel->getFiltered($keyword);

        return $this->response->setJSON([
            'data' => $rows,
        ]);
    }

    public function save(): ResponseInterface
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $guruModel = new GuruModel();
        $id = (int) ($this->request->getPost('id') ?? 0);
        $nip = trim((string) $this->request->getPost('nip'));
        $nama = trim((string) $this->request->getPost('nama'));
        $password = trim((string) $this->request->getPost('password'));
        $uid = trim((string) $this->request->getPost('uid_kartu'));

        if ($nip === '' || $nama === '' || $password === '') {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'NIP, Nama, dan Password wajib diisi.',
            ]);
        }

        $file = $this->request->getFile('gambar');
        if ($file && $file->isValid() && $file->getSize() > 2 * 1024 * 1024) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'Ukuran file maksimal 2MB.',
            ]);
        }

        $gambarBaru = $this->handleGuruUpload();

        if ($id > 0) {
            $old = $guruModel->select('gambar')->find($id);
            $data = [
                'nip' => $nip,
                'nama' => $nama,
                'password' => $password,
                'uid_kartu' => $uid,
            ];

            if ($gambarBaru !== '') {
                $data['gambar'] = $gambarBaru;
                if (!empty($old['gambar'])) {
                    $oldPath = FCPATH . 'uploads/guru/' . $old['gambar'];
                    if (is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }
            }

            $guruModel->saveGuru($id, $data);
        } else {
            $guruModel->saveGuru(0, [
                'nip' => $nip,
                'nama' => $nama,
                'password' => $password,
                'uid_kartu' => $uid,
                'gambar' => $gambarBaru,
            ]);
        }

        return $this->response->setJSON([
            'ok' => true,
        ]);
    }

    public function delete(): ResponseInterface
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $guruModel = new GuruModel();
        $id = (int) ($this->request->getPost('id') ?? 0);
        if ($id <= 0) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'ID guru tidak valid.',
            ]);
        }

        $old = $guruModel->select('gambar')->find($id);
        if (!empty($old['gambar'])) {
            $oldPath = FCPATH . 'uploads/guru/' . $old['gambar'];
            if (is_file($oldPath)) {
                unlink($oldPath);
            }
        }

        $guruModel->deleteById($id);

        return $this->response->setJSON([
            'ok' => true,
        ]);
    }

    public function ajax(): ResponseInterface
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $guruModel = new GuruModel();
        $keyword = trim((string) $this->request->getGet('keyword'));

        $rows = $guruModel->getFiltered($keyword);

        $html = '';
        foreach ($rows as $row) {
            $img = '-';
            if (!empty($row['gambar'])) {
                $img = "<img src='/uploads/guru/{$row['gambar']}' width='50' height='50' style='object-fit:cover;border-radius:6px;'>";
            }
            $id = (int) $row['id'];
            $nip = esc($row['nip'] ?? '');
            $nama = esc($row['nama'] ?? '');
            $password = esc($row['password'] ?? '');
            $uid = esc($row['uid_kartu'] ?? '');

            $html .= "<tr>
                <td>{$img}</td>
                <td>{$nip}</td>
                <td>{$nama}</td>
                <td>{$uid}</td>
                <td>
                    <button class='btn btn-warning btn-sm'
                        data-bs-toggle='modal'
                        data-bs-target='#modalGuru'
                        onclick=\"editMode({$id},'{$nip}','{$nama}','{$password}','{$uid}')\">
                        <i class='bi bi-pencil'></i>
                    </button>
                    <a href='/admin/guru/action?aksi=hapus&id={$id}'
                       onclick=\"return confirm('Hapus guru?')\"
                       class='btn btn-danger btn-sm'>
                       <i class='bi bi-trash'></i>
                    </a>
                </td>
              </tr>";
        }

        return $this->response->setBody($html);
    }
}
