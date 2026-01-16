<?php

namespace App\Models;

use CodeIgniter\Model;

class ReportsModel extends Model
{
    protected $DBGroup = 'ffe'; // or 'ffe' depending on your asset source
    protected $table = 'assets';    // change if different
    
    public function excelLocationList()
    {
        $sql = "
            SELECT id,
                CASE 
                    WHEN loc_type = 2 THEN CONCAT(label, ' BRANCH')
                    WHEN loc_type = 3 THEN CONCAT(label, ' WAREHOUSE')
                    ELSE CONCAT(label, ' HO')
                END AS label
            FROM dbo.tbllocation
            WHERE active = 'YES'
            ORDER BY label ASC
        ";

        return $this->db->query($sql)->getResult();
    }

    public function exportAssetConsolidated($tdate)
    {
        $sql = "
            SELECT 
                a.id as ffe_id,
                b.label as ffe_type,
                c.label as ffe_desc,
                d.label as purpose,
                e.label as location_branch,
                f.label as location_type,
                g.label as department,
                h.label as acquisition_type,
                a.acquisition_cost,
                a.acquisition_date,
                i.label as proof_ownership,
                a.proof_ownershipno,
                j.label as insurance_type,
                a.coverage_amount,
                k.label as status,
                a.useful_life,
                a.salvage_value,
                a.monthly_depreciation,
                a.asset_currentlife,
                a.accumulated_depreciation,
                a.netbook_value,
                a.engine_number,
                a.chassis_number,
                a.model,
                a.color,
                a.serial_number,
                a.note,
                a.make,
                a.year_model,
                CONCAT(m.first, ' ', m.middle, ' ', m.last) as holder,
                l.foaa_number,
                0 as tmp_id,
                a.location_address,
                a.ffe_no,
                a.supplier
            FROM dbo.tblffe_masterfile a
            LEFT JOIN dbo.tblffe_type b ON a.ffe_type = b.id
            LEFT JOIN dbo.tblffe_desc c ON a.ffe_desc = c.id
            LEFT JOIN dbo.tblpurpose d ON a.purpose = d.id
            LEFT JOIN dbo.tbllocation e ON a.location_branch = e.id
            LEFT JOIN dbo.tbllocation_type f ON a.location_type = f.id
            LEFT JOIN dbo.tbldepartments g ON a.department = g.id
            LEFT JOIN dbo.tblacquisition h ON a.acquisition_type = h.id
            LEFT JOIN dbo.tblproof_ownership i ON a.proof_ownership = i.id
            LEFT JOIN dbo.tblinsurance_type j ON a.insurance_type = j.id
            LEFT JOIN dbo.tblstatus k ON a.status = k.id
            LEFT JOIN dbo.tblfoaa_masterfile l ON a.id = l.ffe_id AND l.request_status = 3
            LEFT JOIN dbo.system_accounts m ON l.holder = m.employee_id
            WHERE a.request_status = 1
            AND a.acquisition_date <= ?
        ";

        return $this->db->query($sql, [$tdate])->getResult();
    }

    public function exportAssetByLocation($tdate, $location)
    {
        $sql = "
            SELECT 
                a.id as ffe_id,
                b.label as ffe_type,
                c.label as ffe_desc,
                d.label as purpose,
                e.label as location_branch,
                f.label as location_type,
                g.label as department,
                h.label as acquisition_type,
                a.acquisition_cost,
                a.acquisition_date,
                i.label as proof_ownership,
                a.proof_ownershipno,
                j.label as insurance_type,
                a.coverage_amount,
                k.label as status,
                a.useful_life,
                a.salvage_value,
                a.monthly_depreciation,
                a.asset_currentlife,
                a.accumulated_depreciation,
                a.netbook_value,
                a.engine_number,
                a.chassis_number,
                a.model,
                a.color,
                a.serial_number,
                a.note,
                a.make,
                a.year_model,
                CONCAT(m.first, ' ', m.middle, ' ', m.last) as holder,
                l.foaa_number,
                0 as tmp_id,
                a.location_address,
                a.ffe_no,
                a.supplier
            FROM dbo.tblffe_masterfile a
            LEFT JOIN dbo.tblffe_type b ON a.ffe_type = b.id
            LEFT JOIN dbo.tblffe_desc c ON a.ffe_desc = c.id
            LEFT JOIN dbo.tblpurpose d ON a.purpose = d.id
            LEFT JOIN dbo.tbllocation e ON a.location_branch = e.id
            LEFT JOIN dbo.tbllocation_type f ON a.location_type = f.id
            LEFT JOIN dbo.tbldepartments g ON a.department = g.id
            LEFT JOIN dbo.tblacquisition h ON a.acquisition_type = h.id
            LEFT JOIN dbo.tblproof_ownership i ON a.proof_ownership = i.id
            LEFT JOIN dbo.tblinsurance_type j ON a.insurance_type = j.id
            LEFT JOIN dbo.tblstatus k ON a.status = k.id
            LEFT JOIN dbo.tblfoaa_masterfile l ON a.id = l.ffe_id AND l.request_status = 3
            LEFT JOIN dbo.system_accounts m ON l.holder = m.employee_id
            WHERE a.request_status = 1
            AND a.acquisition_date <= ?
            AND a.location_branch = ?
        ";

        return $this->db->query($sql, [$tdate, $location])->getResult();
    }

    public function depreciationAssetList()
    {
        $sql = "SELECT * FROM test_db.dbo.ffe_depre ORDER BY ffe_id ASC";
        return $this->db->query($sql)->getResult();
    }

    public function deleteAsset($ffe_id)
    {
        $sql = "DELETE FROM test_db.dbo.ffe_depre WHERE ffe_id = ?";
        return $this->db->query($sql, [$ffe_id]);
    }
}
