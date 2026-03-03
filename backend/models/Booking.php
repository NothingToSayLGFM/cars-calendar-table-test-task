<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "rc_bookings".
 *
 * @property int $booking_id
 * @property int|null $uid
 * @property int|null $car_id
 * @property int|null $user_id
 * @property int|null $added_by
 * @property int|null $company_id
 * @property string $source
 * @property int|null $agent_id
 * @property int|null $sales
 * @property string|null $other
 * @property string|null $direct
 * @property string|null $start_date
 * @property string|null $pickup_location
 * @property string|null $pickup_place_id
 * @property float|null $pickup_latitude
 * @property float|null $pickup_longitude
 * @property int|null $pickup_driver
 * @property string|null $pickup_driver_note
 * @property string|null $end_date
 * @property string|null $drop_location
 * @property string|null $drop_place_id
 * @property float|null $drop_latitude
 * @property float|null $drop_longitude
 * @property int|null $drop_driver
 * @property string|null $drop_driver_note
 * @property int|null $send_sms_to_drivers
 * @property int|null $send_sms_to_me
 * @property float|null $total_amount
 * @property string|null $currency_id
 * @property int $city_id
 * @property string|null $client_full_name
 * @property string|null $special_request
 * @property int|null $cancellation_answer_id
 * @property string|null $cancellation_reason
 * @property int $open_date
 * @property string|null $paid_at
 * @property int $status
 * @property int $payment_status
 * @property int $is_reserved
 * @property int $is_deleted
 * @property int|null $cancelled_by
 * @property string|null $cancelled_at
 * @property string $created_at
 * @property string|null $updated_at
 * @property string|null $deleted_at
 * @property int $replacement
 * @property int|null $is_agent
 */
class Booking extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const SOURCE_AGENT = 'agent';
    const SOURCE_WEBSITE = 'website';
    const SOURCE_INSTAGRAM = 'instagram';
    const SOURCE_OTHER = 'other';
    const SOURCE_DIRECT = 'direct';
    const SOURCE_CARSSS = 'carsss';
    const SOURCE_SALES = 'sales';
    const SOURCE_DWM = 'dwm';
    const SOURCE_HOURLY = 'hourly';
    const SOURCE_CHAUFFEUR = 'chauffeur';
    const SOURCE_LPO = 'lpo';
    const SOURCE_CAR_SERVICE = 'car-service';
    const DIRECT_WHATSAPP = 'whatsapp';
    const DIRECT_WEBSITE = 'website';
    const DIRECT_INSTAGRAM = 'instagram';
    const DIRECT_FACEBOOK = 'facebook';
    const DIRECT_REFERRAL = 'referral';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'rc_bookings';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['uid', 'car_id', 'user_id', 'added_by', 'company_id', 'agent_id', 'sales', 'other', 'direct', 'start_date', 'pickup_location', 'pickup_place_id', 'pickup_latitude', 'pickup_longitude', 'pickup_driver', 'end_date', 'drop_location', 'drop_place_id', 'drop_latitude', 'drop_longitude', 'drop_driver', 'send_sms_to_drivers', 'send_sms_to_me', 'total_amount', 'currency_id', 'client_full_name', 'special_request', 'cancellation_answer_id', 'cancellation_reason', 'paid_at', 'cancelled_by', 'cancelled_at', 'updated_at', 'deleted_at', 'is_agent'], 'default', 'value' => null],
            [['drop_driver_note'], 'default', 'value' => ''],
            [['city_id'], 'default', 'value' => 1],
            [['is_deleted'], 'default', 'value' => 0],
            [['booking_id', 'source', 'replacement'], 'required'],
            [['booking_id', 'uid', 'car_id', 'user_id', 'added_by', 'company_id', 'agent_id', 'sales', 'pickup_driver', 'drop_driver', 'send_sms_to_drivers', 'send_sms_to_me', 'city_id', 'cancellation_answer_id', 'open_date', 'status', 'payment_status', 'is_reserved', 'is_deleted', 'cancelled_by', 'replacement', 'is_agent'], 'integer'],
            [['source', 'direct', 'cancellation_reason'], 'string'],
            [['start_date', 'end_date', 'paid_at', 'cancelled_at', 'created_at', 'updated_at', 'deleted_at'], 'safe'],
            [['pickup_latitude', 'pickup_longitude', 'drop_latitude', 'drop_longitude', 'total_amount'], 'number'],
            [['other', 'pickup_location', 'pickup_place_id', 'pickup_driver_note', 'drop_location', 'drop_place_id', 'drop_driver_note', 'client_full_name'], 'string', 'max' => 255],
            [['currency_id'], 'string', 'max' => 3],
            [['special_request'], 'string', 'max' => 500],
            ['source', 'in', 'range' => array_keys(self::optsSource())],
            ['direct', 'in', 'range' => array_keys(self::optsDirect())],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'booking_id' => 'Booking ID',
            'uid' => 'Uid',
            'car_id' => 'Car ID',
            'user_id' => 'User ID',
            'added_by' => 'Added By',
            'company_id' => 'Company ID',
            'source' => 'Source',
            'agent_id' => 'Agent ID',
            'sales' => 'Sales',
            'other' => 'Other',
            'direct' => 'Direct',
            'start_date' => 'Start Date',
            'pickup_location' => 'Pickup Location',
            'pickup_place_id' => 'Pickup Place ID',
            'pickup_latitude' => 'Pickup Latitude',
            'pickup_longitude' => 'Pickup Longitude',
            'pickup_driver' => 'Pickup Driver',
            'pickup_driver_note' => 'Pickup Driver Note',
            'end_date' => 'End Date',
            'drop_location' => 'Drop Location',
            'drop_place_id' => 'Drop Place ID',
            'drop_latitude' => 'Drop Latitude',
            'drop_longitude' => 'Drop Longitude',
            'drop_driver' => 'Drop Driver',
            'drop_driver_note' => 'Drop Driver Note',
            'send_sms_to_drivers' => 'Send Sms To Drivers',
            'send_sms_to_me' => 'Send Sms To Me',
            'total_amount' => 'Total Amount',
            'currency_id' => 'Currency ID',
            'city_id' => 'City ID',
            'client_full_name' => 'Client Full Name',
            'special_request' => 'Special Request',
            'cancellation_answer_id' => 'Cancellation Answer ID',
            'cancellation_reason' => 'Cancellation Reason',
            'open_date' => 'Open Date',
            'paid_at' => 'Paid At',
            'status' => 'Status',
            'payment_status' => 'Payment Status',
            'is_reserved' => 'Is Reserved',
            'is_deleted' => 'Is Deleted',
            'cancelled_by' => 'Cancelled By',
            'cancelled_at' => 'Cancelled At',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'deleted_at' => 'Deleted At',
            'replacement' => 'Replacement',
            'is_agent' => 'Is Agent',
        ];
    }


    /**
     * column source ENUM value labels
     * @return string[]
     */
    public static function optsSource()
    {
        return [
            self::SOURCE_AGENT => 'agent',
            self::SOURCE_WEBSITE => 'website',
            self::SOURCE_INSTAGRAM => 'instagram',
            self::SOURCE_OTHER => 'other',
            self::SOURCE_DIRECT => 'direct',
            self::SOURCE_CARSSS => 'carsss',
            self::SOURCE_SALES => 'sales',
            self::SOURCE_DWM => 'dwm',
            self::SOURCE_HOURLY => 'hourly',
            self::SOURCE_CHAUFFEUR => 'chauffeur',
            self::SOURCE_LPO => 'lpo',
            self::SOURCE_CAR_SERVICE => 'car-service',
        ];
    }

    /**
     * column direct ENUM value labels
     * @return string[]
     */
    public static function optsDirect()
    {
        return [
            self::DIRECT_WHATSAPP => 'whatsapp',
            self::DIRECT_WEBSITE => 'website',
            self::DIRECT_INSTAGRAM => 'instagram',
            self::DIRECT_FACEBOOK => 'facebook',
            self::DIRECT_REFERRAL => 'referral',
        ];
    }

    /**
     * @return string
     */
    public function displaySource()
    {
        return self::optsSource()[$this->source];
    }

    /**
     * @return bool
     */
    public function isSourceAgent()
    {
        return $this->source === self::SOURCE_AGENT;
    }

    public function setSourceToAgent()
    {
        $this->source = self::SOURCE_AGENT;
    }

    /**
     * @return bool
     */
    public function isSourceWebsite()
    {
        return $this->source === self::SOURCE_WEBSITE;
    }

    public function setSourceToWebsite()
    {
        $this->source = self::SOURCE_WEBSITE;
    }

    /**
     * @return bool
     */
    public function isSourceInstagram()
    {
        return $this->source === self::SOURCE_INSTAGRAM;
    }

    public function setSourceToInstagram()
    {
        $this->source = self::SOURCE_INSTAGRAM;
    }

    /**
     * @return bool
     */
    public function isSourceOther()
    {
        return $this->source === self::SOURCE_OTHER;
    }

    public function setSourceToOther()
    {
        $this->source = self::SOURCE_OTHER;
    }

    /**
     * @return bool
     */
    public function isSourceDirect()
    {
        return $this->source === self::SOURCE_DIRECT;
    }

    public function setSourceToDirect()
    {
        $this->source = self::SOURCE_DIRECT;
    }

    /**
     * @return bool
     */
    public function isSourceCarsss()
    {
        return $this->source === self::SOURCE_CARSSS;
    }

    public function setSourceToCarsss()
    {
        $this->source = self::SOURCE_CARSSS;
    }

    /**
     * @return bool
     */
    public function isSourceSales()
    {
        return $this->source === self::SOURCE_SALES;
    }

    public function setSourceToSales()
    {
        $this->source = self::SOURCE_SALES;
    }

    /**
     * @return bool
     */
    public function isSourceDwm()
    {
        return $this->source === self::SOURCE_DWM;
    }

    public function setSourceToDwm()
    {
        $this->source = self::SOURCE_DWM;
    }

    /**
     * @return bool
     */
    public function isSourceHourly()
    {
        return $this->source === self::SOURCE_HOURLY;
    }

    public function setSourceToHourly()
    {
        $this->source = self::SOURCE_HOURLY;
    }

    /**
     * @return bool
     */
    public function isSourceChauffeur()
    {
        return $this->source === self::SOURCE_CHAUFFEUR;
    }

    public function setSourceToChauffeur()
    {
        $this->source = self::SOURCE_CHAUFFEUR;
    }

    /**
     * @return bool
     */
    public function isSourceLpo()
    {
        return $this->source === self::SOURCE_LPO;
    }

    public function setSourceToLpo()
    {
        $this->source = self::SOURCE_LPO;
    }

    /**
     * @return bool
     */
    public function isSourceCarService()
    {
        return $this->source === self::SOURCE_CAR_SERVICE;
    }

    public function setSourceToCarService()
    {
        $this->source = self::SOURCE_CAR_SERVICE;
    }

    /**
     * @return string
     */
    public function displayDirect()
    {
        return self::optsDirect()[$this->direct];
    }

    /**
     * @return bool
     */
    public function isDirectWhatsapp()
    {
        return $this->direct === self::DIRECT_WHATSAPP;
    }

    public function setDirectToWhatsapp()
    {
        $this->direct = self::DIRECT_WHATSAPP;
    }

    /**
     * @return bool
     */
    public function isDirectWebsite()
    {
        return $this->direct === self::DIRECT_WEBSITE;
    }

    public function setDirectToWebsite()
    {
        $this->direct = self::DIRECT_WEBSITE;
    }

    /**
     * @return bool
     */
    public function isDirectInstagram()
    {
        return $this->direct === self::DIRECT_INSTAGRAM;
    }

    public function setDirectToInstagram()
    {
        $this->direct = self::DIRECT_INSTAGRAM;
    }

    /**
     * @return bool
     */
    public function isDirectFacebook()
    {
        return $this->direct === self::DIRECT_FACEBOOK;
    }

    public function setDirectToFacebook()
    {
        $this->direct = self::DIRECT_FACEBOOK;
    }

    /**
     * @return bool
     */
    public function isDirectReferral()
    {
        return $this->direct === self::DIRECT_REFERRAL;
    }

    public function setDirectToReferral()
    {
        $this->direct = self::DIRECT_REFERRAL;
    }
}
