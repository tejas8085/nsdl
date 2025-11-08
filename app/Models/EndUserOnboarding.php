<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EndUserOnboarding extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'business_entity_type',
        'payment_receipt',

        'business_legal_name', 'brand_name', 'store_name','merchant_website', 'addressaddress',
        'turnover_financial_year', 'turnover_amount', 'pin_code', 'state', 'district', 'city', 'establishment_year', 'business_mobile', 'business_email', 'business_pan', 'business_cin', 'partnership_deed_number', 'shop_act_number', 'gstin',
        'nature_of_business', 'mcc', 'merchant_website_url',

        'personal_name', 'personal_address', 'personal_pin_code', 'personal_state', 'personal_district', 'personal_city',
        'personal_mobile', 'personal_email', 'personal_pan', 'kyc_document_type', 'kyc_document_number', 'passport_expiry_date',

        'product_type', 'max_daily_amount', 'min_txn_limit', 'max_txn_limit', 'credit_limit',

        'account_type', 'beneficiary_name', 'bank_account_number', 'ifsc_code', 'bank_name', 'branch_name', 'bank_pin_code', 'bank_state', 'bank_district', 'bank_city',

        'merchant_vpa',

        'business_pan_doc', 'business_address_proof_type',
        'business_address_proof', 'moa_copy', 'aoa_copy', 'registration_certificate', 'gst_registration_document', 'business_licence_document', 'store_inside_image', 'store_outside_image', 'nsdl_declaration', 'nsdl_ma_declaration', 'board_resolution', 'filed_itr',
         'reason_not_filing_itr','ind_pan_card','kyc_doc_front_page','kyc_doc_back_page','ind_address_proof_type','ind_address_proof','ind_photo', 'bank_account_proof_type','bank_account_proof',
         'partnership_deed',
        'status',
    ];

    protected $casts = [
        'filed_itr' => 'boolean',
        'business_pan_doc' => 'string',
        'business_address_proof' => 'string',
        'moa_copy' => 'string',
        'aoa_copy' => 'string',
        'registration_certificate' => 'string',
        'gst_registration_document' => 'string',
        'business_licence_document' => 'string',
        'store_inside_image' => 'string',
        'store_outside_image' => 'string',
        'nsdl_declaration' => 'string',
        'nsdl_ma_declaration' => 'string',
        'board_resolution' => 'string',
        'ind_pan_card' => 'string',
        'kyc_doc_front_page' => 'string',
        'kyc_doc_back_page' => 'string',
        'ind_address_proof_type' => 'string',
        'ind_address_proof' => 'string',
        'ind_photo' => 'string',
        'payment_receipt' => 'string',
        'bank_account_proof'=>'string',
        'partnership_deed'=>'string',

        
    ];

     public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function getDocStatus($docKey)
{
    // Default behavior until you build a proper table
    return $this->attributes[$docKey . '_status'] ?? 'pending';
}

public function getDocRemark($docKey)
{
    return $this->attributes[$docKey . '_remark'] ?? null;
}
// app/Models/EndUserOnboarding.php


// app/Models/EndUserOnboarding.php
public function documents()
{
    return $this->hasMany(\App\Models\EndUserOnboardingDocument::class, 'end_user_onboarding_id');
}

}
