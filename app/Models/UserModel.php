<?php
namespace App\Models;
use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'user';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama', 'email', 'image', 'password',
        'role_id', 'is_active', 'date_created'
    ];
    protected $useTimestamps = false;

    protected $validationRules = [
        'nama'     => 'required|min_length[3]|max_length[128]',
        'email'    => 'required|valid_email|is_unique[user.email,id,{id}]',
        'password' => 'required|min_length[8]'
    ];

    protected $validationMessages = [
        'nama' => [
            'required' => 'Nama harus diisi',
            'min_length' => 'Nama minimal 3 karakter'
        ],
        'email' => [
            'required' => 'Email harus diisi',
            'valid_email' => 'Format email tidak valid',
            'is_unique' => 'Email sudah terdaftar'
        ]
    ];

    public function getUserWhere($where = null)
    {
        return $this->where($where)->first();
    }

    public function getUsersWithRole()
    {
        return $this->select('user.*, role.role')
                    ->join('role', 'role.id = user.role_id')
                    ->findAll();
    }

    public function cekUserAccess($roleId, $menuId)
    {
        $db = \Config\Database::connect();
        return $db->table('user_access_menu')
                ->where('role_id', $roleId)
                ->where('menu_id', $menuId)
                ->countAllResults() > 0;
    }

    public function getUserLimit($limit = 10, $offset = 0)
    {
        return $this->findAll($limit, $offset);
    }
}
