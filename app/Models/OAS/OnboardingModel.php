<?php

namespace App\Models\OAS;

use CodeIgniter\Model;

class OnboardingModel extends Model
{

    protected $db;
    protected $paccss;
    protected $session;
    protected $helper;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->paccss = \Config\Database::connect('paccss');
        $this->session = \Config\Services::session();
        helper('utility');
    }

    public function get_province()
    {
        $sql = "SELECT StateID id, StateDesc name FROM pacs_ropali_prod.dbo.addr_province ORDER BY StateDesc";
        $query = $this->db->query($sql);

        return $query->getResultArray();
    }

    public function get_city($province)
    {
        $sql = "SELECT CityID id, CityName name FROM pacs_ropali_prod.dbo.addr_city WHERE StateID = ? ORDER BY CityName";
        $query = $this->db->query($sql, [$province]);

        return $query->getResultArray();
    }

    public function get_brgy($city)
    {
        $sql = "SELECT CityZipId id, zipcode name FROM pacs_ropali_prod.dbo.add_brgy WHERE city = ? ORDER BY zipcode";
        $query = $this->db->query($sql, [$city]);

        return $query->getResultArray();
    }

    public function get_residential_type()
    {
        $sql = "select code id,description name from pacs_ropali_prod.dbo.GenericValues 
			WHERE Category = 'RESIDENTIAL_TYPE' and IsActive = 1 order by SortOrder";
        $query = $this->db->query($sql);

        return $query->getResultArray();
    }

    public function get_length_of_stay()
    {
        $sql = "select code id,description name from pacs_ropali_prod.dbo.GenericValues 
			WHERE Category = 'YEARS_OF_STAY' and IsActive = 1 order by SortOrder";
        $query = $this->db->query($sql);

        return $query->getResultArray();
    }

    public function get_purpose_of_buying()
    {
        $sql = "select code id,description name from pacs_ropali_prod.dbo.GenericValues 
			WHERE Category = 'PURPOSE_OF_BUYING' and IsActive = 1 order by SortOrder";
        $query = $this->db->query($sql);

        return $query->getResultArray();
    }

    public function get_gagamit_ng_motor()
    {
        $sql = "select description id,description name from pacs_ropali_prod.dbo.GenericValues 
			WHERE Category = 'GAGAMIT_NG_MOTOR' and IsActive = 1 order by SortOrder";
        $query = $this->db->query($sql);

        return $query->getResultArray();
    }

    public function get_source_of_downpayment()
    {
        $sql = "select description id,description name from pacs_ropali_prod.dbo.GenericValues 
			WHERE Category = 'SOURCE_OF_DOWNPAYMENT' and IsActive = 1 order by SortOrder";
        $query = $this->db->query($sql);

        return $query->getResultArray();
    }

    public function get_affiliation()
    {
        $sql = "select description id,description name from pacs_ropali_prod.dbo.GenericValues 
			WHERE Category = 'AFFILIATION' and IsActive = 1 order by SortOrder";
        $query = $this->db->query($sql);

        return $query->getResultArray();
    }

    public function get_reason_for_pastdue()
    {
        $sql = "select description id,description name from pacs_ropali_prod.dbo.GenericValues 
			WHERE Category = 'REASON_FOR_PASTDUE' and IsActive = 1 order by SortOrder";
        $query = $this->db->query($sql);

        return $query->getResultArray();
    }

    public function get_other_dealer()
    {
        $sql = "select description id,description name from pacs_ropali_prod.dbo.GenericValues 
			WHERE Category = 'OTHER_DEALER' and IsActive = 1 order by SortOrder";
        $query = $this->db->query($sql);

        return $query->getResultArray();
    }

    public function get_nationality()
    {
        $sql = "SELECT nat_id id, nat_short name FROM pacs_ropali_prod.dbo.tblnationality
                ORDER BY CASE WHEN nat_id = 'PH' THEN 1 ELSE 4 END, nat_short";
        $query = $this->db->query($sql);

        return $query->getResultArray();
    }

    public function get_relations()
    {

        $sql = "select code id,description name from pacs_ropali_prod.dbo.GenericValues 
			WHERE Category = 'CHARACTER_REF_RELATION' and IsActive = 1 order by SortOrder";
        $query = $this->db->query($sql);

        return $query->getResultArray();
    }

    public function get_work_relations()
    {

        $sql = "select code id,description name from pacs_ropali_prod.dbo.GenericValues 
			WHERE Category = 'WORK_REFERENCE' and IsActive = 1 order by SortOrder";
        $query = $this->db->query($sql);

        return $query->getResultArray();
    }

    public function get_income_source()
    {
        $sql = "SELECT code AS id, description AS name
        FROM pacs_ropali_prod.GenericValues
        WHERE Category = 'INCOME_SOURCE' AND IsActive = 1
        ORDER BY SortOrder";

        $query = $this->db->query($sql);

        return $query->getResultArray();
    }

    public function get_income_frequency()
    {
        $sql = "select code id,description name from pacs_ropali_prod.dbo.GenericValues 
			WHERE Category = 'INCOME_FREQUENCY' and IsActive = 1 order by SortOrder";
        $query = $this->db->query($sql);

        return $query->getResultArray();
    }

    public function get_years_in_business()
    {
        $sql = "select code id,description name from pacs_ropali_prod.dbo.GenericValues 
			WHERE Category = 'YEARS_IN_BUSINESS' and IsActive = 1 order by SortOrder";
        $query = $this->db->query($sql);

        return $query->getResultArray();
    }

    public function get_valid_id($class)
    {
        $sql = "SELECT gov_code id, govIdDesc name FROM pacs_ropali_prod.dbo.tblgovernmentID WHERE IdClass = ? ORDER BY govIdDesc";
        $query = $this->db->query($sql, [$class]);

        return $query->getResultArray();
    }

    public function get_civilstatus()
    {
        $sql = "SELECT mar_id id, UPPER(LEFT(mar_desc,1))+LOWER(SUBSTRING(mar_desc,2,LEN(mar_desc))) as name FROM pacs_ropali_prod.dbo.tblmarital_status ORDER BY mar_desc ASC";
        $query = $this->db->query($sql);

        return $query->getResultArray();
    }



    // Method to fetch contact info based on customer ID
    public function fetchContactInfo($customer_id)
    {
        $sql_update = "UPDATE pacs_ropali_prod.dbo.CRF SET CurrentStage = 'forms/Page3' WHERE customerid_link = ?";
        $this->db->query($sql_update, [$customer_id]);

        // Query to retrieve customer contact information
        $query_str = "
        SELECT
            (SELECT emailAdd FROM customer_basic_profile WHERE customerid = ?) AS emailAdd,
            (SELECT sec_cp FROM customer_other_cp WHERE customerid = ?) AS sec_cp,
            (SELECT a.region FROM customer_place_kasalukuyan a WHERE a.customerid = ?) AS pres_reg,
            (SELECT a.region_code FROM tbl_region a LEFT JOIN customer_place_kasalukuyan b ON a.id = b.region WHERE b.customerid = ?) AS pres_reg_desc,
            (SELECT a.province FROM customer_place_kasalukuyan a WHERE a.customerid = ?) AS pres_prov,
            (SELECT a.city FROM customer_place_kasalukuyan a WHERE a.customerid = ?) AS pres_city,
            (SELECT a.barangay FROM customer_place_kasalukuyan a WHERE a.customerid = ?) AS pres_brgy,
            (SELECT a.house_no FROM customer_place_kasalukuyan a WHERE a.customerid = ?) AS pres_houseNo,
            (SELECT a.street FROM customer_place_kasalukuyan a WHERE a.customerid = ?) AS pres_street,
            (SELECT a.landmark FROM customer_place_kasalukuyan a WHERE a.customerid = ?) AS pres_landmark,
            (SELECT a.CurAddrLat FROM customer_place_kasalukuyan a WHERE a.customerid = ?) AS CurAddrLat,
            (SELECT a.CurAddrLng FROM customer_place_kasalukuyan a WHERE a.customerid = ?) AS CurAddrLng,
            (SELECT a.region FROM customer_place_other a WHERE a.customerid = ?) AS perm_reg,
            (SELECT a.region_code FROM tbl_region a LEFT JOIN customer_place_other b ON a.id = b.region WHERE b.customerid = ?) AS perm_reg_desc,
            (SELECT a.province FROM customer_place_other a WHERE a.customerid = ?) AS perm_prov,
            (SELECT a.city FROM customer_place_other a WHERE a.customerid = ?) AS perm_city,
            (SELECT a.barangay FROM customer_place_other a WHERE a.customerid = ?) AS perm_brgy,
            (SELECT a.house_no FROM customer_place_other a WHERE a.customerid = ?) AS perm_houseNo,
            (SELECT a.street FROM customer_place_other a WHERE a.customerid = ?) AS perm_street,
            (SELECT a.landmark FROM customer_place_other a WHERE a.customerid = ?) AS perm_landmark,
            (SELECT a.PerAddrLat FROM customer_place_other a WHERE a.customerid = ?) AS PerAddrLat,
            (SELECT a.PerAddrLng FROM customer_place_other a WHERE a.customerid = ?) AS PerAddrLng,
            (SELECT len_add FROM customer_house WHERE customerid = ?) AS len_add,
            (SELECT h_owned_by FROM customer_house WHERE customerid = ?) AS owned_by,
            (SELECT description FROM years_residence_msts a JOIN customer_house b ON a.code = b.len_add WHERE b.customerid = ?) AS len_add_desc,
            (SELECT description FROM residential_type_msts a JOIN customer_house b ON a.code = b.h_owned_by WHERE b.customerid = ?) AS owned_by_desc
        ";

        // Prepare and execute the query with parameters
        $query = $this->db->query($query_str, array_fill(0, 27, $customer_id));

        if ($query->getNumRows() > 0) {
            $contact_info = $query->getRowArray();
            return [
                'status' => true,
                'msg' => 'success',
                'data' => [
                    'sec_cp'        => $contact_info['sec_cp'],
                    'emailAdd'      => $contact_info['emailAdd'],
                    'pres_reg'      => $contact_info['pres_reg'],
                    'pres_prov'     => $contact_info['pres_prov'],
                    'pres_city'     => $contact_info['pres_city'],
                    'pres_brgy'     => $contact_info['pres_brgy'],
                    'pres_houseNo'  => $contact_info['pres_houseNo'],
                    'pres_reg_desc' => $contact_info['pres_reg_desc'],
                    'pres_street'   => $contact_info['pres_street'],
                    'pres_landmark' => $contact_info['pres_landmark'],
                    'CurAddrLat'    => $contact_info['CurAddrLat'],
                    'CurAddrLng'    => $contact_info['CurAddrLng'],
                    'perm_reg'      => $contact_info['perm_reg'],
                    'perm_reg_desc' => $contact_info['perm_reg_desc'],
                    'perm_prov'     => $contact_info['perm_prov'],
                    'perm_city'     => $contact_info['perm_city'],
                    'perm_brgy'     => $contact_info['perm_brgy'],
                    'perm_houseNo'  => $contact_info['perm_houseNo'],
                    'perm_street'   => $contact_info['perm_street'],
                    'perm_landmark' => $contact_info['perm_landmark'],
                    'PerAddrLat'    => $contact_info['PerAddrLat'],
                    'PerAddrLng'    => $contact_info['PerAddrLng'],
                    'len_add'       => $contact_info['len_add'],
                    'owned_by'      => $contact_info['owned_by'],
                    'len_add_desc'  => $contact_info['len_add_desc'],
                    'owned_by_desc' => $contact_info['owned_by_desc']
                ]
            ];
        } else {
            return [
                'status' => false,
                'msg' => 'No record found.'
            ];
        }
    }

    public function insertPage4($data)
    {
        $this->db->transStart();  // Start transaction

        if ($data['for_update'] == '0' || $data['for_update'] == 0) {
            // INSERT
            $sql = "INSERT INTO pacs_ropali_prod.dbo.customer_other_details
                    (customerid, reference1_name, reference1_relation, ref1_cp, ref1_provins, ref1_city, ref1_brgy,
                    reference2_name, reference2_relation, ref2_cp, ref2_provins, ref2_city, ref2_brgy,
                    reference3_name, reference3_relation, ref3_cp, ref3_provins, ref3_city, ref3_brgy)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $this->db->query($sql, [
                $data['Customerid'],
                $data['RefName_1'],
                $data['RefRel_1'],
                $data['RefMobile_1'],
                $data['RefProvince_1'],
                $data['RefCity_1'],
                $data['RefBarangay_1'],
                $data['RefName_2'],
                $data['RefRel_2'],
                $data['RefMobile_2'],
                $data['RefProvince_2'],
                $data['RefCity_2'],
                $data['RefBarangay_2'],
                $data['RefName_3'],
                $data['RefRel_3'],
                $data['RefMobile_3'],
                $data['RefProvince_3'],
                $data['RefCity_3'],
                $data['RefBarangay_3'],
            ]);
        } else {
            // UPDATE
            $sql = "UPDATE pacs_ropali_prod.dbo.customer_other_details
                    SET reference1_name = ?, reference1_relation = ?, ref1_cp = ?, ref1_provins = ?, ref1_city = ?, ref1_brgy = ?,
                    reference2_name = ?, reference2_relation = ?, ref2_cp = ?, ref2_provins = ?, ref2_city = ?, ref2_brgy = ?,
                    reference3_name = ?, reference3_relation = ?, ref3_cp = ?, ref3_provins = ?, ref3_city = ?, ref3_brgy = ?
                    WHERE customerid = ?";

            $this->db->query($sql, [
                $data['RefName_1'],
                $data['RefRel_1'],
                $data['RefMobile_1'],
                $data['RefProvince_1'],
                $data['RefCity_1'],
                $data['RefBarangay_1'],
                $data['RefName_2'],
                $data['RefRel_2'],
                $data['RefMobile_2'],
                $data['RefProvince_2'],
                $data['RefCity_2'],
                $data['RefBarangay_2'],
                $data['RefName_3'],
                $data['RefRel_3'],
                $data['RefMobile_3'],
                $data['RefProvince_3'],
                $data['RefCity_3'],
                $data['RefBarangay_3'],
                $data['Customerid']
            ]);
        }

        $this->db->transComplete();  // Complete the transaction

        if ($this->db->transStatus() === false) {
            return ['status' => 'ERROR', 'msg' => 'Error occurred on the request.'];
        }

        return ['status' => 'SUCCESS', 'msg' => 'Details successfully saved.', 'customerid' => $data['Customerid']];
    }

    public function getCharacterReferences($Customerid)
    {
        $this->db->query("UPDATE pacs_ropali_prod.dbo.CRF SET CurrentStage = 'forms/Page4' WHERE customerid_link = ?", [$Customerid]);

        $sql = "SELECT
                customerid, reference1_name, reference1_relation, ref1_cp, ref1_provins, ref1_city, ref1_brgy,
                reference2_name, reference2_relation, ref2_cp, ref2_provins, ref2_city, ref2_brgy,
                reference3_name, reference3_relation, ref3_cp, ref3_provins, ref3_city, ref3_brgy
                FROM pacs_ropali_prod.dbo.customer_other_details
                WHERE customerid = ?";

        $query = $this->db->query($sql, [$Customerid]);
        $result = $query->getRowArray();

        if ($result) {
            return ['status' => true, 'msg' => 'success', 'data' => $result];
        } else {
            return ['status' => false, 'msg' => 'No record found'];
        }
    }
}
