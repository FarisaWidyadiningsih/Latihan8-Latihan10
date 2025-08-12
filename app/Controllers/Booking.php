<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\BukuModel;

class Booking extends BaseController
{
    protected $bookingModel;
    protected $bukuModel;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
        $this->bukuModel    = new BukuModel();
    }

    // Halaman utama untuk melihat daftar booking
    public function index()
    {
        $data = [
            'judul'   => 'Data Booking Buku',
            'booking' => $this->bookingModel->getBookingWithDetails()
        ];

        return view('templates/header', $data)
            . view('templates/sidebar', $data)
            . view('templates/topbar', $data)
            . view('booking/index', $data)
            . view('templates/footer');
    }

    // Halaman daftar buku untuk dipilih
    public function form()
    {
        $data = [
            'judul' => 'Pilih Buku untuk Booking',
            'buku'  => $this->bukuModel->getBuku()
        ];

        return view('templates/header', $data)
            . view('templates/sidebar', $data)
            . view('templates/topbar', $data)
            . view('booking/form', $data)
            . view('templates/footer');
    }

    // Booking buku berdasarkan id_buku
    public function tambah($id_buku)
    {
        $userId = session()->get('id');

        if (!$userId) {
            return redirect()->to('/autentifikasi');
        }

        $this->bookingModel->createBooking($userId, $id_buku);
        $this->bukuModel->updateDibooking($id_buku, 1); // update status dibooking

        return redirect()->to('/booking');
    }

    // Hapus booking
    public function hapus($id)
    {
        $this->bookingModel->delete($id);
        return redirect()->to('/booking');
    }
}
