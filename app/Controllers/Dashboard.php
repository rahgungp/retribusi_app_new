<?php
namespace App\Controllers;

use App\Models\PedagangModel;
use App\Models\TagihanModel;
use App\Models\TransaksiModel;
use App\Models\BlockchainLogModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $pedagangModel  = new PedagangModel();
        $tagihanModel   = new TagihanModel();
        $transaksiModel = new TransaksiModel();
        $chainStatus    = $this->blockchain->verifyChain();

        $recent = $transaksiModel->orderBy('created_at', 'DESC')->limit(5)->findAll();
        $recent = array_map(fn($r) => $this->decryptNominal($r), $recent);

        return view('dashboard/index', [
            'title'           => 'Dashboard',
            'total_pedagang'  => $pedagangModel->countAll(),
            'pedagang_aktif'  => $pedagangModel->where('status', 'aktif')->countAllResults(),
            'total_tagihan'   => $tagihanModel->countAll(),
            'tagihan_lunas'   => $tagihanModel->where('status', 'lunas')->countAllResults(),
            'tagihan_pending' => $tagihanModel->where('status', 'pending')->countAllResults(),
            'total_transaksi' => $transaksiModel->where('status', 'sukses')->countAllResults(),
            'chain_valid'     => $chainStatus['valid'],
            'chain_blocks'    => $chainStatus['total_blocks'],
            'recent_tx'       => $recent,
        ]);
    }
}
