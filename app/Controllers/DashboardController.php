<?php
class DashboardController
{
    public function index(): void
    {
        $periode = PeriodeModel::aktif();
        $stat = $periode ? PenilaianModel::statistik((int) $periode['id_periode']) : null;
        $terbaru = $periode
            ? PenilaianModel::laporan(['periode' => $periode['id_periode']], Auth::is('penilai') ? Auth::id() : 0)
            : [];
        View::render('dashboard/index', [
            'periode' => $periode,
            'stat' => $stat,
            'terbaru' => array_slice($terbaru, 0, 6),
            'judul' => 'Dashboard',
        ]);
    }
}
