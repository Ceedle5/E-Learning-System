<?php

namespace App\Models;

class Asset_obj
{

	private $asset_id;
	private $ffe_type;
	private $ffe_desc;
	private $purpose_id;
	private $location_type;
	private $location_branch;
	private $location_address;
	private $department;
	private $acquisition_type;
	private $acquisition_cost;
	private $acquisition_date;
	private $status;
	private $request_status;
	private $useful_life;
	private $salvage_value;
	private $monthly_depreciation;
	private $asset_currentlife;
	private $accumulated_depreciation;
	private $netbook_value;
	private $record_by;
	private $record_date;
	private $proof_ownership;
	private $proof_ownershipno;
	private $engine_number;
	private $chassis_number;
	private $model;
	private $color;
	private $insurance_type;
	private $coverage_amount;
	private $serial_number;
	private $note;
	private $make;
	private $year_model;
	private $qty;
	private $ffe_no;
	private $supplier;
	private $lastupdate_by;
	private $lastupdate_date;
	private $plate_no;
	private $premium_amount;
	private $policy_period_from;
	private $policy_period_to;
	private $source_document_no;
	private $project_title;
	private $start_date;
	private $target_completion_date;
	private $location;
	private $address;
	private $objectives;
	private $team_members;
	private $tools_used;
	private $budget;
	private $document_type;
	private $poNumber;
	private $TraNumber;
	private $MacAddress;
	private $ProductKey;
	private $IssuedDate;
	private $PurchaseFrom;
	private $PurchaseTo;
	protected $category;
	private $item_specifications_json;
	protected $requested_by;


	public function setAssetID($asset_id)
	{
		$this->asset_id = $asset_id;
	}

	public function setFFEType($ffe_type)
	{
		$this->ffe_type = $ffe_type;
	}

	public function setFFEDesc($ffe_desc)
	{
		$this->ffe_desc = $ffe_desc;
	}

	public function setPurposeID($purpose_id)
	{
		$this->purpose_id = $purpose_id;
	}

	public function setLocationType($location_type)
	{
		$this->location_type = $location_type;
	}

	public function setLocationBranch($location_branch)
	{
		$this->location_branch = $location_branch;
	}

	public function setLocationAddress($location_address)
	{
		$this->location_address = $location_address;
	}

	public function setDepartment($department)
	{
		$this->department = $department;
	}

	public function setAcquisitionType($acquisition_type)
	{
		$this->acquisition_type = $acquisition_type;
	}

	public function setAcquisitionCost($acquisition_cost)
	{
		$this->acquisition_cost = $acquisition_cost;
	}

	public function setAcquisitionDate($acquisition_date)
	{
		$this->acquisition_date = $acquisition_date;
	}

	public function setStatus($status)
	{
		$this->status = $status;
	}

	public function setRequestStatus($request_status)
	{
		$this->request_status = $request_status;
	}

	public function setUsefulLife($useful_life)
	{
		$this->useful_life = $useful_life;
	}

	public function setSalvageValue($salvage_value)
	{
		$this->salvage_value = $salvage_value;
	}

	public function setMonthlyDepreciation($monthly_depreciation)
	{
		$this->monthly_depreciation = $monthly_depreciation;
	}

	public function setAssetCurrentLife($asset_currentlife)
	{
		$this->asset_currentlife = $asset_currentlife;
	}

	public function setAccumulatedDepreciation($accumulated_depreciation)
	{
		$this->accumulated_depreciation = $accumulated_depreciation;
	}

	public function setNetBookValue($netbook_value)
	{
		$this->netbook_value = $netbook_value;
	}

	public function setRecordBy($record_by)
	{
		$this->record_by = $record_by;
	}

	public function setRecordDate($record_date)
	{
		$this->record_date = $record_date;
	}

	public function setProofOwnership($proof_ownership)
	{
		$this->proof_ownership = $proof_ownership;
	}

	public function setProofOwnershipNo($proof_ownershipno)
	{
		$this->proof_ownershipno = $proof_ownershipno;
	}

	public function setEngineNumber($engine_number)
	{
		$this->engine_number = $engine_number;
	}

	public function setChassisNumber($chassis_number)
	{
		$this->chassis_number = $chassis_number;
	}

	public function setModel($model)
	{
		$this->model = $model;
	}

	public function setColor($color)
	{
		$this->color = $color;
	}

	public function setInsuranceType($insurance_type)
	{
		$this->insurance_type = $insurance_type;
	}

	public function setCoverageAmount($coverage_amount)
	{
		$this->coverage_amount = $coverage_amount;
	}

	public function setSerialNumber($serial_number)
	{
		$this->serial_number = $serial_number;
	}

	public function setNote($note)
	{
		$this->note = $note;
	}

	public function setYearModel($year_model)
	{
		$this->year_model = $year_model;
	}

	public function setQTY($qty)
	{
		$this->qty = $qty;
	}

	public function setFFENo($ffe_no)
	{
		$this->ffe_no = $ffe_no;
	}

	public function setSupplier($supplier)
	{
		$this->supplier = $supplier;
	}

	public function setMake($make)
	{
		$this->make = $make;
	}

	public function setLastUpdateBy($lastupdate_by)
	{
		$this->lastupdate_by = $lastupdate_by;
	}

	public function setLastupdateDate($lastupdate_date)
	{
		$this->lastupdate_date = $lastupdate_date;
	}


	public function setPlateNo($plate_no)
	{
		$this->plate_no = $plate_no;
	}


	public function setPremiumAmount($premium_amount)
	{
		$this->premium_amount = $premium_amount;
	}

	public function setPolicyPeriodFrom($policy_period_from)
	{
		$this->policy_period_from = $policy_period_from;
	}

	public function setPolicyPeriodTo($policy_period_to)
	{
		$this->policy_period_to = $policy_period_to;
	}


	public function setPoNumber($val)
	{
		$this->poNumber = $val;
	}
	public function setTraNumber($val)
	{
		$this->TraNumber = $val;
	}
	public function setMacAddress($val)
	{
		$this->MacAddress = $val;
	}
	public function setProductKey($val)
	{
		$this->ProductKey = $val;
	}
	public function setIssuedDate($val)
	{
		$this->IssuedDate = $val;
	}
	public function setPurchaseFrom($val)
	{
		$this->PurchaseFrom = $val;
	}
	public function setPurchaseTo($val)
	{
		$this->PurchaseTo = $val;
	}

	public function getAssetID()
	{
		return $this->asset_id;
	}

	public function getFFEType()
	{
		return $this->ffe_type;
	}

	public function getFFEDesc()
	{
		return $this->ffe_desc;
	}

	public function getPurposeID()
	{
		return $this->purpose_id;
	}

	public function getLocationType()
	{
		return $this->location_type;
	}

	public function getLocationBranch()
	{
		return $this->location_branch;
	}

	public function getLocationAddress()
	{
		return $this->location_address;
	}

	public function getDepartment()
	{
		return $this->department;
	}

	public function getAcquisitionType()
	{
		return $this->acquisition_type;
	}

	public function getAcquisitionCost()
	{
		return $this->acquisition_cost;
	}

	public function getAcquisitionDate()
	{
		return $this->acquisition_date;
	}

	public function getStatus()
	{
		return $this->status;
	}

	public function getRequestStatus()
	{
		return $this->request_status;
	}

	public function getUsefulLife()
	{
		return $this->useful_life;
	}

	public function getSalvageValue()
	{
		return $this->salvage_value;
	}

	public function getMonthlyDepreciation()
	{
		return $this->monthly_depreciation;
	}

	public function getAssetCurrentLife()
	{
		return $this->asset_currentlife;
	}

	public function getAccumulatedDepreciation()
	{
		return $this->accumulated_depreciation;
	}

	public function getNetBookValue()
	{
		return $this->netbook_value;
	}

	public function getRecordBy()
	{
		return $this->record_by;
	}

	public function getRecordDate()
	{
		return $this->record_date;
	}

	public function getProofOwnership()
	{
		return $this->proof_ownership;
	}

	public function getProofOwnershipNo()
	{
		return $this->proof_ownershipno;
	}

	public function getEngineNumber()
	{
		return $this->engine_number;
	}

	public function getChassisNumber()
	{
		return $this->chassis_number;
	}

	public function getModel()
	{
		return $this->model;
	}

	public function getColor()
	{
		return $this->color;
	}

	public function getInsuranceType()
	{
		return $this->insurance_type;
	}

	public function getCoverageAmount()
	{
		return $this->coverage_amount;
	}

	public function getSerialNumber()
	{
		return $this->serial_number;
	}

	public function getNote()
	{
		return $this->note;
	}

	public function getYearModel()
	{
		return $this->year_model;
	}

	public function getQTY()
	{
		return $this->qty;
	}

	public function getFFENo()
	{
		return $this->ffe_no;
	}

	public function getSupplier()
	{
		return $this->supplier;
	}

	public function getMake()
	{
		return $this->make;
	}

	public function getLastUpdateBy()
	{
		return $this->lastupdate_by;
	}

	public function getLastupdateDate()
	{
		return $this->lastupdate_date;
	}

	public function getPlateNo()
	{
		return $this->plate_no;
	}


	public function getPremiumAmount()
	{
		return $this->premium_amount;
	}

	public function getPolicyPeriodFrom()
	{
		return $this->policy_period_from;
	}

	public function getPolicyPeriodTo()
	{
		return $this->policy_period_to;
	}

	public function setSourceDocumentNo($val)
	{
		$this->source_document_no = $val;
	}
	public function getSourceDocumentNo()
	{
		return $this->source_document_no;
	}

	public function setProjectTitle($val)
	{
		$this->project_title = $val;
	}
	public function getProjectTitle()
	{
		return $this->project_title;
	}

	public function setStartDate($val)
	{
		$this->start_date = $val;
	}
	public function getStartDate()
	{
		return $this->start_date;
	}

	public function setTargetCompletionDate($val)
	{
		$this->target_completion_date = $val;
	}
	public function getTargetCompletionDate()
	{
		return $this->target_completion_date;
	}

	public function setLocation($val)
	{
		$this->location = $val;
	}
	public function getLocation()
	{
		return $this->location;
	}

	public function setAddress($val)
	{
		$this->address = $val;
	}
	public function getAddress()
	{
		return $this->address;
	}

	public function setObjectives($val)
	{
		$this->objectives = $val;
	}
	public function getObjectives()
	{
		return $this->objectives;
	}

	public function setTeamMembers($val)
	{
		$this->team_members = $val;
	}
	public function getTeamMembers()
	{
		return $this->team_members;
	}

	public function setToolsUsed($val)
	{
		$this->tools_used = $val;
	}
	public function getToolsUsed()
	{
		return $this->tools_used;
	}

	public function setBudget($val)
	{
		$this->budget = $val;
	}
	public function getBudget()
	{
		return $this->budget;
	}

	public function setDocumentType($val)
	{
		$this->document_type = $val;
	}
	public function getDocumentType()
	{
		return $this->document_type;
	}


	public function setCategory($val)
	{
		$this->category = $val;
	}
	public function getCategory()
	{
		return $this->category;
	}

	public function setItemSpecificationsJson($json)
	{
		$this->item_specifications_json = $json;
	}

	public function getItemSpecificationsJson()
	{
		return $this->item_specifications_json;
	}

	public function setRequestedBy($requested_by)
	{
		$this->requested_by = $requested_by;
	}

	public function getRequestedBy()
	{
		return $this->requested_by;
	}
	public function getPoNumber()
	{
		return $this->poNumber;
	}
	public function getTraNumber()
	{
		return $this->TraNumber;
	}
	public function getMacAddress()
	{
		return $this->MacAddress;
	}
	public function getProductKey()
	{
		return $this->ProductKey;
	}
	public function getIssuedDate()
	{
		return $this->IssuedDate;
	}
	public function getPurchaseFrom()
	{
		return $this->PurchaseFrom;
	}
	public function getPurchaseTo()
	{
		return $this->PurchaseTo;
	}
}
