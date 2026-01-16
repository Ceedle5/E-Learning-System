<?php

namespace App\Models;

use CodeIgniter\Model;
use Exception;

class EmployeeModel extends Model
{
    protected $DBGroup = 'ffe';
    protected $table      = 'tbl_ere_rating'; 
    protected $primaryKey = 'id';          
    protected $returnType = 'array';


    public function getEmployeesByDept(array $selectEmp = [], string $rating_period = null): array
    {
        $session      = session();
        $deptId       = $session->get('departmentId');
        $location     = $session->get('location');
        $baseDeptId   = $session->get('BaseDeptID');
        $positionId   = $session->get('Position');
        $employeeType = $session->get('employeeType');


        $positionName = null;
        if (!empty($positionId)) {
            $row = $this->db->table('DRC_Employee')
                ->select('position')
                ->where('employeeNo', $session->get('EmployeeNo'))
                ->get()
                ->getRow();
            if ($row && !empty($row->position)) {
                $positionName = $row->position;
            }
        }


        $quarterEndDate = null;
        if ($rating_period && preg_match('/Q([1-4])-(\d{4})/', $rating_period, $matches)) {
            $quarterMap = ['1' => 'March', '2' => 'June', '3' => 'September', '4' => 'December'];
            $quarterEndDate = date('Y-m-d', strtotime("last day of {$quarterMap[$matches[1]]} {$matches[2]}"));
        }

        $hoLocations = ['ORTIGAS', 'HEAD OFFICE', 'HMC HEAD OFFICE', 'MTB HEAD OFFICE', 'RC HEAD OFFICE', 'MBC HEAD OFFICE'];
        $configLevel = in_array($location, $hoLocations) ? 'ho' : 'branch';


        $configRow = $this->db->table('tbl_ere_config')
            ->select('config_type, custom_data')
            ->where('config_level', $configLevel)
            ->get()
            ->getRowArray();

        $configType = trim($configRow['config_type'] ?? 'default');
        $customData = $configRow['custom_data'] ?? null;

        $builder = $this->db->table('DRC_Employee AS e')
            ->select("e.employeeNo, e.employeeName, e.position, e.departmentId, e.hireDate")
            ->whereNotIn('e.employmentStatus', ['AWOL', 'Terminated', 'Resigned']);


        if ($configLevel === 'ho') {
            if ($configType === 'default') {
                $builder->where('e.departmentId', $baseDeptId)
                    ->whereIn('e.location', $hoLocations);
            } elseif ($configType === 'custom' && $customData) {
                $rules = json_decode($customData, true) ?? [];
                foreach ($rules as $rule) {
                    if (!empty($rule['Dept'])) {
                        $builder->where('e.departmentId', $rule['Dept']);
                    }
                    if (!empty($rule['AdditionalFilter'])) {
                        $filter = strtolower($rule['AdditionalFilter']);
                        if ($filter === 'employee_type' && !empty($employeeType)) {
                            $builder->where('e.employeeType', $employeeType);
                        } elseif ($filter === 'position' && !empty($positionName)) {
                            $jobFamily = preg_replace('/\s+\d+$/', '', $positionName);
                            $builder->like('e.position', $jobFamily);
                        }
                    }
                }
            }
        } else {
            if ($configType === 'default') {
                $builder->where('e.location', $location)
                    ->whereNotIn('e.location', $hoLocations);
            } elseif ($configType === 'custom') {
                if ($customData === 'by_dept') {
                    $builder->where('e.departmentId', $baseDeptId)
                        ->whereNotIn('e.location', $hoLocations);
                } elseif ($customData === 'by_location') {
                    $builder->where('e.location', $location)
                        ->whereNotIn('e.location', $hoLocations);
                } elseif ($customData === 'by_position' && !empty($positionName)) {
                    $builder->like('e.position', $positionName)
                        ->whereNotIn('e.location', $hoLocations);
                }
            }
        }

        if (!empty($selectEmp)) {
            $builder->whereNotIn('e.employeeNo', $selectEmp);
        }


        if ($quarterEndDate) {
            $builder->where('e.hireDate <=', $quarterEndDate);
        }

        return $builder->orderBy('e.employeeName', 'ASC')->get()->getResultArray();
    }



    public function saveEreRecord($employeeId, $evaluatorId, $rating, $ratingPeriod, $deptId, $position)
    {
        if (!$employeeId || $rating === null || !$ratingPeriod || !$evaluatorId || !$deptId) {
            return 'Missing required parameters.';
        }

        try {

            $exists = $this->db->table('tbl_ere')
                ->where([
                    'Ratee'        => $employeeId,
                    'Rater'        => $evaluatorId,
                    'PeriodCovered' => $ratingPeriod,
                    'DeptID'       => $deptId
                ])
                ->countAllResults();

            if ($exists > 0) {
                return "Record already exists for employee $employeeId in $ratingPeriod.";
            }


            $insertData = [
                'Ratee'        => $employeeId,
                'Rater'        => $evaluatorId,
                'Rating'       => $rating,
                'RatingDate'   => date('Y-m-d H:i:s'),
                'PeriodCovered' => (string) $ratingPeriod,
                'Position'      => $position,
                'DeptID'       => $deptId

            ];

            $this->db->table('tbl_ere')->insert($insertData);

            if ($this->db->affectedRows() <= 0) {
                return 'Failed to insert record.';
            }

            return true;
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }



    public function getAllRatings()
    {
        return $this->select('Rate, RateDesc, RateImage')
            ->orderBy('Rate', 'ASC')
            ->findAll();
    }
    
    public function getEreResults($PeriodCovered, $EmployeeNo)
    {
        $db = \Config\Database::connect($this->DBGroup);

        $sql = "
            SELECT 
                X.PeriodCovered,
                CONVERT(VARCHAR(10), X.RatingDate, 120) AS rate_date,
                CAST(R.Rate AS NVARCHAR(10)) + ' - ' + R.RateDesc AS Rating,
                DE.employeeName AS name,
                R.RateImage
            FROM tbl_ere X
            LEFT JOIN DRC_Employee DE ON DE.employeeNo = X.Ratee
            LEFT JOIN tbl_ere_rating R ON R.Rate = X.Rating
            WHERE X.PeriodCovered = ? 
              AND X.Rater = ?
            ORDER BY X.Rating DESC
        ";

        $results = $db->query($sql, [$PeriodCovered, $EmployeeNo])->getResultArray();

        foreach ($results as &$row) {
            if (!empty($row['RateImage'])) {
                $row['RateImage'] = base_url('assets/ratings/' . $row['RateImage']);
            }
        }

        return $results;
    }


    public function getReport($PeriodCovered, $DeptID)
    {
        if ($DeptID === 'all') {
            $sql = "
               		
            SELECT a.PeriodCovered,
                       CONVERT(varchar,a.RatingDate, 120) AS rate_date,
                       CONCAT(R.Rate,' - ',R.RateDesc) AS Rating,
					   c.employeeName,
                       DD.deptName AS deptName,
                       R.RateImage
                FROM tbl_ere a
                LEFT JOIN DRC_Employee sa ON CAST(sa.employeeNo as nvarchar(20)) = a.Ratee
                LEFT JOIN DRC_Department DD ON CAST(DD.deptid as nvarchar(20)) = sa.departmentId
                LEFT JOIN tbl_ere_rating R ON R.Rate = a.Rating
                LEFT JOIN DRC_Employee c ON CAST(a.Ratee as nvarchar(20)) = c.employeeNo
                WHERE a.PeriodCovered = ?
                ORDER BY a.Rating DESC

            ";
            $query = $this->db->query($sql, [$PeriodCovered]);
        } else {
            $sql = "
                SELECT X.PeriodCovered,
                       CONVERT(varchar,X.RatingDate, 120) AS rate_date,
                       CONCAT(R.Rate,' - ',R.RateDesc) AS Rating,
                       DE.employeeName,
                       R.RateImage,
                       DD.deptName AS deptName
                FROM tbl_ere X
                LEFT JOIN DRC_Employee DE ON CAST(X.Ratee as nvarchar(20)) = DE.employeeNo
                LEFT JOIN DRC_Department DD ON CAST(DD.deptid as nvarchar(20)) = DE.departmentId
                LEFT JOIN tbl_ere_rating R ON R.Rate = X.Rating
                WHERE X.PeriodCovered = ? AND CAST(DE.departmentId as nvarchar(20)) = ?
                ORDER BY X.Rating DESC

            ";
            $query = $this->db->query($sql, [$PeriodCovered, $DeptID]);
        }

        return $query->getResultArray();
    }





    public function getSummary($PeriodCovered, $DeptID)
    {
        if ($DeptID === 'all') {
            $sql = "
						SELECT 
			DD.deptName,
			D.employeeName,
			C.count_rater,
			C.total_rating,
			FORMAT((C.total_rating / C.count_rater), 'N2') average,X.PeriodCovered
			FROM tbl_ere X
			 LEFT JOIN (
				SELECT employeeNo,  employeeName ,MIN(departmentId) OVER (PARTITION BY departmentId) BaseDeptID FROM DRC_Employee
			) D ON D.employeeNo = X.Ratee
			 LEFT JOIN DRC_Department DD ON DD.deptid = D.BaseDeptID
			 LEFT JOIN (
				SELECT SUM(X.count_rater) count_rater,SUM(X.Rating) total_rating,X.Ratee FROM (
					SELECT COUNT(X.Rater) count_rater,X.Ratee,X.Rating
					  FROM tbl_ere X
					 WHERE X.PeriodCovered = '$PeriodCovered'
					GROUP BY X.Rater,X.Ratee,X.Rating
				) X GROUP BY X.Ratee
			 ) C ON C.Ratee = X.Ratee
			WHERE X.PeriodCovered = '$PeriodCovered'
			GROUP BY D.employeeName,C.count_rater,C.total_rating,DD.deptName,X.PeriodCovered
          ";

            $query = $this->db->query($sql, [$PeriodCovered, $PeriodCovered]);
        } else {
            $sql = "
                    SELECT DD.deptName as departmentName,
                     D.employeeName,
                     C.count_rater,
                     C.total_rating,
                     FORMAT((C.total_rating / C.count_rater), 'N2') AS average,
                     X.PeriodCovered
              FROM tbl_ere X
              LEFT JOIN (
                  SELECT employeeNo, employeeName,
                         MIN(departmentId) OVER (PARTITION BY departmentId) BaseDeptID 
                  FROM DRC_Employee
              ) D ON D.employeeNo = X.Ratee
              LEFT JOIN DRC_Department DD ON DD.deptid = D.BaseDeptID
              LEFT JOIN (
                  SELECT SUM(X.count_rater) AS count_rater,
                         SUM(X.Rating) AS total_rating,
                         X.Ratee
                  FROM (
                      SELECT COUNT(X.Rater) AS count_rater,
                             X.Ratee,X.Rating
                      FROM tbl_ere X
                      WHERE X.PeriodCovered = ?
                      GROUP BY X.Rater,X.Ratee,X.Rating
                  ) X
                  GROUP BY X.Ratee
              ) C ON C.Ratee = X.Ratee
              WHERE D.BaseDeptID = ? AND X.PeriodCovered = ?
              GROUP BY D.employeeName,C.count_rater,C.total_rating,DD.deptName,X.PeriodCovered
          ";

            $query = $this->db->query($sql, [$PeriodCovered, $DeptID, $PeriodCovered]);
        }

        return $query->getResultArray();
    }

    public function getDepartments()
    {
        return $this->db->table('DRC_Department')
            ->select('deptid as id, deptName as name')
            ->orderBy('deptName', 'ASC')
            ->get()
            ->getResultArray();
    }


    public function getResult(string $period, ?string $deptId = null): array
    {
        $sql = "
        WITH RatingSummary AS (
            SELECT 
                X.Ratee,
                COUNT(DISTINCT X.Rater) AS count_rater,
                SUM(X.Rating) AS total_rating,
                CAST(SUM(X.Rating) AS FLOAT) / COUNT(DISTINCT X.Rater) AS avg_rating
            FROM tbl_ere X
            WHERE X.PeriodCovered = ?
            GROUP BY X.Ratee
        )
        SELECT 
            D.employeeName,
            RS.count_rater,
            RS.total_rating,
            RS.avg_rating AS average,
            X.PeriodCovered,
            D.location,
            CASE 
                WHEN D.location IN ('ORTIGAS','ALINGOG CENTER','HEAD OFFICE') 
                    THEN DD.deptName 
                ELSE D.location 
            END AS deptName,
            D.position,
            D.employeeType,
            R.RateDesc
        FROM tbl_ere X
        LEFT JOIN RatingSummary RS ON RS.Ratee = X.Ratee
        LEFT JOIN (
            SELECT 
                employeeNo, employeeName, 
                MIN(departmentId) OVER (PARTITION BY departmentName) AS BaseDeptID,
                location, position, employeeType
            FROM DRC_Employee
        ) D ON D.employeeNo = X.Ratee
        LEFT JOIN DRC_Department DD ON DD.deptid = D.BaseDeptID
        LEFT JOIN tbl_ere_rating R 
            ON R.Rate = CEILING(RS.avg_rating)
        WHERE X.PeriodCovered = ?
        " . ($deptId ? "AND D.BaseDeptID = ?" : "") . "
        GROUP BY 
            D.employeeName, RS.count_rater, RS.total_rating, RS.avg_rating,
            DD.deptName, X.PeriodCovered, D.location, D.position, D.employeeType, R.RateDesc;
        ";
    
        $params = [$period, $period];
        if ($deptId) $params[] = $deptId;
    
        return $this->db->query($sql, $params)->getResultArray();
    }

    
  

    /**
     * Count active employees
     */
    public function countEmployees(): int
    {
        $sql = "SELECT COUNT(1) AS count_employee 
                FROM DRC_Employee
                WHERE employmentStatus NOT IN('AWOL','TERMINATED','RESIGNED')";

        return $this->db->query($sql)->getRow()->count_employee ?? 0;
    }

    /**
     * Count raters for given period
     */
    public function countRaters(string $period): int
    {
        $sql = "SELECT SUM(X.count_rater) AS count_rater 
                FROM (
                    SELECT 1 AS count_rater 
                    FROM tbl_ere 
                    WHERE PeriodCovered = ? 
                    GROUP BY Rater, PeriodCovered
                ) X";

        return $this->db->query($sql, [$period])->getRow()->count_rater ?? 0;
    }
}
