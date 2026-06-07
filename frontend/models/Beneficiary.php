<?php

namespace frontend\models;

use backend\models\Beneficiary as BackendBeneficiary;
use Yii;
use yii\web\IdentityInterface;

/**
 * Beneficiary identity model for frontend authentication
 */
class Beneficiary extends BackendBeneficiary implements IdentityInterface
{
    public $password;
    public $rememberMe = true;

    /**
     * Finds an identity by the given ID.
     *
     * @param string|int $id the ID to be looked for
     * @return IdentityInterface|null the identity object
     */
    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id, 'status' => 'active']);
    }

    /**
     * Finds an identity by the given token.
     *
     * @param string $token the token to be looked for
     * @return IdentityInterface|null the identity object
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['access_token' => $token, 'status' => 'active']);
    }

    /**
     * Find beneficiary by email
     */
    public static function findByEmail($email)
    {
        return static::findOne(['email' => $email, 'status' => 'active']);
    }

    /**
     * Returns an ID that can uniquely identify the user
     *
     * @return string|int
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Returns a key that can be used to check the validity of a given identity ID.
     *
     * @return string a key that is used to check the validity of the user identity.
     */
    public function getAuthKey()
    {
        return $this->access_token;
    }

    /**
     * Validates the given auth key.
     *
     * This is required by the IdentityInterface.
     *
     * @param string $authKey the given auth key
     * @return bool whether the given auth key is valid.
     */
    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    /**
     * Validates password
     *
     * @param string $password password to validate
     * @return bool if password provided is valid for current user
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    /**
     * Generates password hash from password and sets it to the model
     *
     * @param string $password
     */
    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    /**
     * Generates "remember me" authentication key
     */
    public function generateAuthKey()
    {
        $this->access_token = Yii::$app->security->generateRandomString();
    }

    /**
     * Validates form
     */
    public function validateForm()
    {
        if (!$this->validate()) {
            return false;
        }

        $user = static::findByEmail($this->email);
        if (!$user || !$user->validatePassword($this->password)) {
            $this->addError('email', 'Incorrect email or password.');
            return false;
        }

        return true;
    }

    /**
     * Login beneficiary
     */
    public function login()
    {
        if (!$this->validateForm()) {
            return false;
        }

        // Generate new token for this session
        $this->generateAuthKey();
        $this->last_login = date('Y-m-d H:i:s');
        $this->save(false);

        return Yii::$app->user->login($this, $this->rememberMe ? 3600 * 24 * 30 : 0);
    }

    /**
     * Get latest poverty assessment
     */
    public function getLatestPovertyStatus()
    {
        $assessment = $this->getLatestAssessment()->one();
        if ($assessment && $assessment->povertyLevel) {
            return [
                'level' => $assessment->povertyLevel->name,
                'icon' => $assessment->povertyLevel->icon,
                'color' => $assessment->povertyLevel->color,
                'date' => $assessment->assessment_date,
            ];
        }
        return null;
    }

    /**
     * Get active assistance
     */
    public function getActiveAssistance()
    {
        return $this->getAssistanceProvided()
            ->where(['status' => 'active'])
            ->orderBy(['provision_date' => SORT_DESC])
            ->all();
    }

    /**
     * Get pending assistance
     */
    public function getPendingAssistance()
    {
        return $this->getAssistanceProvided()
            ->where(['status' => 'pending'])
            ->orderBy(['provision_date' => SORT_DESC])
            ->all();
    }

    /**
     * Get recent follow-ups
     */
    public function getRecentFollowUps($limit = 5)
    {
        return $this->getFollowUps()
            ->orderBy(['follow_up_date' => SORT_DESC])
            ->limit($limit)
            ->all();
    }

    /**
     * Get assessment count
     */
    public function getAssessmentCount()
    {
        return $this->getAssessments()->count();
    }

    /**
     * Get total assistance value
     */
    public function getTotalAssistanceValue()
    {
        return (float) $this->getAssistanceProvided()
            ->select('SUM(amount) as total')
            ->where(['status' => ['active', 'completed']])
            ->scalar() ?? 0;
    }
}
