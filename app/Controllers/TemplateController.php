<?php
class TemplateController
{
    public function index(): void
    {
        $divisi = (int) ($_GET['divisi'] ?? 0);
        View::render('template/index', [
            'daftar' => TemplateModel::daftar($divisi),
            'divisi' => DivisiModel::semua(),
            'filter' => $divisi,
            'judul' => 'Template KPI',
        ]);
    }

    public function form(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $template = $id ? TemplateModel::lengkap($id) : null;
        if ($id && !$template) {
            redirect(url('template'));
        }
        View::render('template/form', [
            'editor' => TemplateModel::untukEditor($template),
            'divisi' => DivisiModel::semua(),
            'judul' => $template ? 'Ubah Template KPI' : 'Buat Template KPI',
        ]);
    }

    public function simpan(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data)) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'errors' => ['Data yang dikirim tidak valid.']]);
            return;
        }
        $hasil = TemplateModel::simpan($data, (int) ($data['id'] ?? 0));
        if ($hasil['errors']) {
            echo json_encode(['ok' => false, 'errors' => $hasil['errors']]);
            return;
        }
        Flash::set('success', 'Template KPI berhasil disimpan.');
        echo json_encode(['ok' => true, 'redirect' => url('template')]);
    }
}
