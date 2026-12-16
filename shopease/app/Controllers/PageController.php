<?php

namespace App\Controllers;

class PageController extends BaseController
{
    public function tentang()
    {
        return view('frontend/tentang', ['title' => 'Tentang ShopEase']);
    }

    public function kontak()
    {
        return view('frontend/kontak', ['title' => 'Hubungi Kami']);
    }

    public function kirimKontak()
    {
        $aturan = [
            'nama'  => 'required|min_length[3]',
            'email' => 'required|valid_email',
            'pesan' => 'required|min_length[10]',
        ];

        if (! $this->validate($aturan)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        return redirect()->to('/kontak')->with('pesan', 'Terima kasih ' . $this->request->getPost('nama') . ', pesan kamu sudah kami terima.');
    }

    public function notFound()
    {
        $this->response->setStatusCode(404);

        return view('frontend/404', ['title' => 'Halaman Tidak Ditemukan']);
    }
}
