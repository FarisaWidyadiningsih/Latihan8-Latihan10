<?php
namespace App\Models;
use CodeIgniter\Model;

class BukuModel extends Model
{
    protected $table = 'buku';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'judul_buku', 'pengarang', 'penerbit', 'tahun_terbit',
        'isbn', 'stok', 'dipinjam', 'dibooking', 'image'
    ];
    protected $useTimestamps = false;

    public function getBuku()
    {
        return $this->findAll();
    }

    public function getBukuWhere($where)
    {
        return $this->where($where)->findAll();
    }

    public function saveBuku($data)
    {
        return $this->insert($data);
    }

    public function updateBuku($id, $data)
    {
        return $this->update($id, $data);
    }

    public function deleteBuku($id)
    {
        return $this->delete($id);
    }

    public function total($field, $where = null)
    {
        if ($where) {
            $this->where($where);
        }
        return $this->selectSum($field)->first()[$field] ?? 0;
    }

    public function updateStok($id, $stok)
    {
        return $this->update($id, ['stok' => $stok]);
    }

    public function updateDipinjam($id, $dipinjam)
    {
        return $this->update($id, ['dipinjam' => $dipinjam]);
    }

    public function updateDibooking($id, $dibooking)
    {
        return $this->update($id, ['dibooking' => $dibooking]);
    }
}