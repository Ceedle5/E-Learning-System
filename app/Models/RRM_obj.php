<?php

namespace App\Models;

class RRM_obj{

	private $rrm_id;
	private $rrm_number;
	private $type;
	private $classification;
	private $basis;
	private $amount;
	private $request_by;
	private $record_stamp;
	private $record_status;
	private $current_holder;
	private $code;
	private $verify_stamp;
	private $notify_date;
	private $asset_id;
	private $branch;
	
	private $formTo;
	private $formAddress;

	private $ffe_json;
	private $purpose;
	private $address;
	private $total_cost;
	private $document_type;
	


	function setRRMID($rrm_id){ $this->rrm_id = $rrm_id; }
	function setRRMNumber($rrm_number){ $this->rrm_number = $rrm_number; }
	function setType($type){ $this->type = $type; }
	function setClassification($classification){ $this->classification = $classification; }
	function setBasis($basis){ $this->basis = $basis; }
	function setAmount($amount){ $this->amount = $amount; }
	function setRequestBy($request_by){$this->request_by = $request_by; }
	function setRecordStamp($record_stamp) {$this->record_stamp = $record_stamp; }
	function setRecordStatus($record_status){$this->record_status = $record_status; }
	function setCurrentHolder($current_holder){ $this->current_holder = $current_holder; }
	function setCode($code){ $this->code = $code;}
	function setVerifyStamp($verify_stamp){ $this->verify_stamp = $verify_stamp; }
	function setNotifyDate($notify_date){ $this->notify_date = $notify_date; }
	function setAssetID($asset_id){ $this->asset_id = $asset_id; }
	function setBranch($branch){ $this->branch = $branch; }
	function setAddress($address){$this->address=$address; }
	function setCost($total_cost){$this->total_cost=$total_cost; }
	function setDoctype($document_type){$this->document_type = $document_type; }
	

	function setFormTo($formTo){ $this->formTo = $formTo; }

	function setFormAddress($formAddress){ $this->formAddress= $formAddress;}
	function setPurpose($purpose){$this->purpose=$purpose; }

	function getRRMID(){ return $this->rrm_id; }
	function getRRMNumber(){ return $this->rrm_number; }
	function getType(){ return $this->type; }
	function getClassification(){ return $this->classification; }
	function getBasis(){ return $this->basis; }
	function getAmount(){ return $this->amount; }
	function getRequestBy(){ return $this->request_by; }
	function getRecordStamp() { return $this->record_stamp; }
	function getRecordStatus(){ return $this->record_status; }
	function getCurrentHolder(){ return $this->current_holder; }
	function getCode(){ return $this->code;}
	function getVerifyStamp(){ return $this->verify_stamp; }
	function getNotifyDate(){ return $this->notify_date; }
	function getAssetID(){ return $this->asset_id; }
	function getBranch(){ return $this->branch; }

	function getFormTo(){ return $this->formTo; }
	function getFormAddress(){ return $this->formAddress; }
	function getPurpose(){return $this->purpose; }
	function getAddress(){return $this->address; }
	function getCost(){return $this->total_cost; }
	function getDoctype(){return $this->document_type; }



	public function setFFEJson($value) {
		$this->ffe_json = $value;
	}
	
	public function getFFEJson() {
		return $this->ffe_json;
	}

}