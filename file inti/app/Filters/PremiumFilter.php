<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class PremiumFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Cek apakah user sudah login
        if (!session()->get('logged_in')) {
            return redirect()->to('/?login=true')->with('error', 'Silakan login terlebih dahulu untuk mengakses fitur premium.');
        }

        // Cek status premium dari session
        if (!session()->get('is_premium')) {
            $uri = $request->getUri();
            $segments = $uri->getSegments();
            $propertyId = null;
            if (count($segments) >= 3 && $segments[0] === 'properti' && $segments[1] === 'detail') {
                $propertyId = $segments[2];
            }
            
            $redirectUrl = '/pricing';
            if ($propertyId !== null) {
                $redirectUrl .= '?property_id=' . $propertyId;
            }
            // Jika bukan premium, arahkan ke halaman pricing
            return redirect()->to($redirectUrl)->with('warning', 'Halaman ini khusus pengguna Premium. Yuk upgrade akunmu!');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak perlu diisi
    }
}
