<?php

namespace App\Models;

use CodeIgniter\Model;
class GeneralSettingsModel extends Model
{

    protected $DBGroup = 'ffe';
    protected $session;
	protected $helper;

	public function __construct()
    {
        parent::__construct();
        helper('utility');
        $this->session = \Config\Services::session();
    }


	public function getSettings(string $code): ?string
    {
        $sql   = "SELECT value FROM system_general_settings WHERE code = ?";
        $query = $this->db->query($sql, [$code]);
        return $query->getRow()?->value ?? null;
    }
	
	public function getCurrenDate(): ?string
    {
        // SQL Server: convert GETDATE() to YYYY-MM-DD
        $sql   = "SELECT CONVERT(VARCHAR(10), GETDATE(), 23) AS date";
        $query = $this->db->query($sql);
        return $query->getRow()?->date ?? null;
    }
	
}
