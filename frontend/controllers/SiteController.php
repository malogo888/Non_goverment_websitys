<?php

namespace frontend\controllers;

use frontend\models\ResendVerificationEmailForm;
use frontend\models\VerifyEmailForm;
use Yii;
use yii\base\InvalidArgumentException;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use common\models\LoginForm;
use frontend\models\PasswordResetRequestForm;
use frontend\models\ResetPasswordForm;
use frontend\models\SignupForm;
use frontend\models\ContactForm;

/**
 * Site controller
 */
class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'signup'],
                'rules' => [
                    [
                        'actions' => ['signup'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => \yii\web\ErrorAction::class,
            ],
            'captcha' => [
                'class' => \yii\captcha\CaptchaAction::class,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * Display programs/assistance categories
     */
    public function actionPrograms()
    {
        $programs = \backend\models\AssistanceCategory::find()
            ->where(['active' => true])
            ->all();

        return $this->render('programs', [
            'programs' => $programs,
        ]);
    }

    /**
     * Display apply form
     */
    public function actionApply()
    {
        $povertyLevels = \backend\models\PovertyLevel::find()->all();
        
        return $this->render('apply', [
            'povertyLevels' => $povertyLevels,
        ]);
    }

    /**
     * Beneficiary login
     */
    public function actionBeneficiaryLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(['beneficiary-dashboard']);
        }

        $model = new \frontend\models\BeneficiaryLoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->redirect(['beneficiary-dashboard']);
        }

        $model->password = '';
        return $this->render('beneficiary-login', ['model' => $model]);
    }

    /**
     * Beneficiary logout
     */
    public function actionBeneficiaryLogout()
    {
        Yii::$app->user->logout();
        return $this->redirect(['index']);
    }

    /**
     * Beneficiary dashboard
     */
    public function actionBeneficiaryDashboard()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['beneficiary-login']);
        }

        $beneficiary = Yii::$app->user->identity;
        
        $statistics = [
            'assessments' => $beneficiary->getAssessmentCount(),
            'active_assistance' => count($beneficiary->getActiveAssistance()),
            'pending_assistance' => count($beneficiary->getPendingAssistance()),
            'total_value' => $beneficiary->getTotalAssistanceValue(),
        ];

        $povertyStatus = $beneficiary->getLatestPovertyStatus();
        $recentFollowUps = $beneficiary->getRecentFollowUps(5);
        $activeAssistance = $beneficiary->getActiveAssistance();

        return $this->render('beneficiary-dashboard', [
            'beneficiary' => $beneficiary,
            'statistics' => $statistics,
            'povertyStatus' => $povertyStatus,
            'recentFollowUps' => $recentFollowUps,
            'activeAssistance' => $activeAssistance,
        ]);
    }

    /**
     * View applications
     */
    public function actionBeneficiaryApplications()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['beneficiary-login']);
        }

        $beneficiary = Yii::$app->user->identity;
        $applications = $beneficiary->getAssessments()->all();

        return $this->render('beneficiary-applications', [
            'beneficiary' => $beneficiary,
            'applications' => $applications,
        ]);
    }

    /**
     * View assistance history
     */
    public function actionBeneficiaryAssistance()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['beneficiary-login']);
        }

        $beneficiary = Yii::$app->user->identity;
        $assistance = $beneficiary->getAssistanceProvided()->all();

        return $this->render('beneficiary-assistance', [
            'beneficiary' => $beneficiary,
            'assistance' => $assistance,
        ]);
    }

    /**
     * View follow-ups
     */
    public function actionBeneficiaryFollowUps()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['beneficiary-login']);
        }

        $beneficiary = Yii::$app->user->identity;
        $followUps = $beneficiary->getFollowUps()->orderBy(['follow_up_date' => SORT_DESC])->all();

        return $this->render('beneficiary-followups', [
            'beneficiary' => $beneficiary,
            'followUps' => $followUps,
        ]);
    }

    /**
     * Logs in a user.
     *
     * @return mixed
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logs out the current user.
     *
     * @return mixed
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return mixed
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail(Yii::$app->params['adminEmail'])) {
                Yii::$app->session->setFlash('success', 'Thank you for contacting us. We will respond to you as soon as possible.');
            } else {
                Yii::$app->session->setFlash('error', 'There was an error sending your message.');
            }

            return $this->refresh();
        }

        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return mixed
     */
    public function actionAbout()
    {
        return $this->render('about');
    }

    /**
     * Signs user up.
     *
     * @return mixed
     */
    public function actionSignup()
    {
        $model = new SignupForm();
        if ($model->load(Yii::$app->request->post()) && $model->signup()) {
            Yii::$app->session->setFlash('success', 'Thank you for registration. Please check your inbox for verification email.');
            return $this->goHome();
        }

        return $this->render('signup', [
            'model' => $model,
        ]);
    }

    /**
     * Requests password reset.
     *
     * @return mixed
     */
    public function actionRequestPasswordReset()
    {
        $model = new PasswordResetRequestForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->session->setFlash('success', 'Check your email for further instructions.');

                return $this->goHome();
            }

            Yii::$app->session->setFlash('error', 'Sorry, we are unable to reset password for the provided email address.');
        }

        return $this->render('requestPasswordResetToken', [
            'model' => $model,
        ]);
    }

    /**
     * Resets password.
     *
     * @param string $token
     * @return mixed
     * @throws BadRequestHttpException
     */
    public function actionResetPassword($token)
    {
        try {
            $model = new ResetPasswordForm($token);
        } catch (InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            Yii::$app->session->setFlash('success', 'New password saved.');

            return $this->goHome();
        }

        return $this->render('resetPassword', [
            'model' => $model,
        ]);
    }

    /**
     * Verify email address
     *
     * @param string $token
     * @throws BadRequestHttpException
     * @return yii\web\Response
     */
    public function actionVerifyEmail($token)
    {
        try {
            $model = new VerifyEmailForm($token);
        } catch (InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }
        if ($model->verifyEmail()) {
            Yii::$app->session->setFlash('success', 'Your email has been confirmed!');
            return $this->goHome();
        }

        Yii::$app->session->setFlash('error', 'Sorry, we are unable to verify your account with provided token.');
        return $this->goHome();
    }

    /**
     * Resend verification email
     *
     * @return mixed
     */
    public function actionResendVerificationEmail()
    {
        $model = new ResendVerificationEmailForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->session->setFlash('success', 'Check your email for further instructions.');
                return $this->goHome();
            }
            Yii::$app->session->setFlash('error', 'Sorry, we are unable to resend verification email for the provided email address.');
        }

        return $this->render('resendVerificationEmail', [
            'model' => $model
        ]);
    }
}
