<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class Auth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $uri = service('uri')->getSegment(1);

        // Belum login sama sekali
        if (! $session->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan login dulu.');
        }

        // Kalau role Public (citizen)
        if ($session->get('role') === 'Public') {
            // Hanya izinkan akses ke halaman publik
            $allowed = ['transparansi', 'penggajian']; // citizen boleh lihat penggajian (detail) & transparansi
            if (! in_array($uri, $allowed)) {
                // Tapi JANGAN logout — cukup alihkan balik
                return redirect()->to('/transparansi')
                                 ->with('error', 'Anda tidak punya akses ke halaman admin.');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // tidak digunakan
    }
}
