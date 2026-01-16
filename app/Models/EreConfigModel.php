<?php

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Database\BaseConnection;

class EreConfigModel extends Model
{
    protected $DBGroup          = 'ffe';
    protected $table            = 'tbl_ere_config';
    protected $primaryKey       = 'RecID';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['config_level', 'config_type', 'custom_data'];
    protected $ffeDB;
    protected $employeeBuilder;
    protected $departmentBuilder;

    public function __construct()
    {
        parent::__construct();

        $this->ffeDB            = \Config\Database::connect('ffe');
        $this->employeeBuilder  = $this->ffeDB->table('DRC_Employee');
        $this->departmentBuilder = $this->ffeDB->table('DRC_Department');
    }


    public function getById(int $id)
    {
        return $this->find($id);
    }

    public function getAllConfigs()
    {
        return $this->findAll();
    }

    public function getConfigById(int $id)
    {
        return $this->find($id);
    }

    public function saveConfig(array $data)
    {
        return $this->save($data);
    }

    public function deleteConfig(int $id)
    {
        return $this->delete($id);
    }


    public function getDepartmentsFromEmployees()
    {
        return $this->employeeBuilder
            ->select('departmentId AS id, departmentName AS name')
            ->distinct()
            ->whereNotIn('employmentStatus', ['AWOL', 'Terminated', 'Resigned'])
            ->orderBy('departmentName', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getDepartments()
    {
        return $this->departmentBuilder
            ->select('deptid AS id, deptName AS name')
            ->orderBy('deptName', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getConfigByLevel(string $configLevel): ?array
    {
        return $this->select('config_type, custom_data')
            ->where('config_level', $configLevel)
            ->get()
            ->getRowArray();
    }
}
