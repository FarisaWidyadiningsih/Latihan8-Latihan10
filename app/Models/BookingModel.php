<?php
namespace App\Models;
use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table = 'booking';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id_user', 'id_buku', 'tgl_booking',
        'batas_ambil', 'status'
    ];
    protected $useTimestamps = false;

    public function getBookingWithDetails()
    {
        return $this->select('booking.*, user.nama, user.email, buku.judul, buku.pengarang')
                    ->join('user', 'user.id = booking.id_user')
                    ->join('buku', 'buku.id = booking.id_buku')
                    ->orderBy('booking.tgl_booking', 'DESC')
                    ->findAll();
    }

    public function getBookingByUser($userId)
    {
        return $this->select('booking.*, buku.judul, buku.pengarang, buku.image')
                    ->join('buku', 'buku.id = booking.id_buku')
                    ->where('booking.id_user', $userId)
                    ->orderBy('booking.tgl_booking', 'DESC')
                    ->findAll();
    }

    public function createBooking($userId, $bukuId)
    {
        $data = [
            'id_user' => $userId,
            'id_buku' => $bukuId,
            'tgl_booking' => date('Y-m-d H:i:s'),
            'batas_ambil' => date('Y-m-d H:i:s', strtotime('+1 day')),
            'status' => 'booking'
        ];
        return $this->insert($data);
    }

    public function updateStatus($id, $status)
    {
        return $this->update($id, ['status' => $status]);
    }

    public function getExpiredBookings()
    {
        return $this->where('batas_ambil <', date('Y-m-d H:i:s'))
                    ->where('status', 'booking')
                    ->findAll();
    }

    public function deleteExpiredBookings()
    {
        return $this->where('batas_ambil <', date('Y-m-d H:i:s'))
                    ->where('status', 'booking')
                    ->delete();
    }
}