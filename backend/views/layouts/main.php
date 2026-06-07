<?php

/** @var \yii\web\View $this */
/** @var string $content */

use backend\assets\AppAsset;
use common\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title ?: 'Dashboard') ?></title>
    <?php $this->head() ?>
</head>
<body class="backend-body">
<?php $this->beginBody() ?>

<div class="app-shell d-flex flex-column min-vh-100">
    <header class="admin-header">
        <div class="container-fluid admin-header-inner d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="brand">
                <?= Html::a('<span class="brand-text">NGO Admin</span>', Yii::$app->homeUrl, ['class' => 'navbar-brand']) ?>
                <div class="brand-subtitle">Backend management console</div>
            </div>
            <div class="header-actions d-flex align-items-center gap-3">
                <?php if (Yii::$app->user->isGuest): ?>
                    <?= Html::a('Login', ['/site/login'], ['class' => 'btn btn-outline-light btn-sm']) ?>
                <?php else: ?>
                    <div class="user-chip"><i class="fas fa-user-circle"></i> <?= Html::encode(Yii::$app->user->identity->username) ?></div>
                    <?= Html::beginForm(['/site/logout'], 'post', ['class' => 'd-inline'])
                        . Html::submitButton('Logout', ['class' => 'btn btn-outline-light btn-sm'])
                        . Html::endForm() ?>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <div class="admin-layout flex-grow-1">
        <div class="container-fluid h-100">
            <div class="row g-0 h-100">
                <aside class="col-xl-2 col-lg-3 col-md-4 admin-sidebar">
                    <div class="sidebar-logo">
                        <div class="sidebar-title">Admin Menu</div>
                        <p class="sidebar-note">Fast access to backend sections</p>
                    </div>
                    <?php $current = Yii::$app->controller->id; ?>
                    <nav class="sidebar-nav">
                        <?= Html::a('<i class="fas fa-tachometer-alt"></i> Dashboard', ['/site/index'], ['class' => 'sidebar-link' . ($current === 'site' ? ' active' : '')]) ?>
                        <?= Html::a('<i class="fas fa-list"></i> Poverty Records', ['/poverty/index'], ['class' => 'sidebar-link' . ($current === 'poverty' ? ' active' : '')]) ?>
                        <?= Html::a('<i class="fas fa-users"></i> Beneficiaries', ['/beneficiary/index'], ['class' => 'sidebar-link' . ($current === 'beneficiary' ? ' active' : '')]) ?>
                        <?= Html::a('<i class="fas fa-building"></i> Organizations', ['/organization/index'], ['class' => 'sidebar-link' . ($current === 'organization' ? ' active' : '')]) ?>
                        <?= Html::a('<i class="fas fa-chart-line"></i> Reports', ['/site/reports'], ['class' => 'sidebar-link']) ?>
                    </nav>
                    <div class="sidebar-footer">
                        <small>Tip: manage records from the menu above.</small>
                    </div>
                </aside>

                <main class="col admin-content">
                    <div class="content-wrapper">
                        <?php if (!empty($this->params['breadcrumbs'])): ?>
                            <?= Breadcrumbs::widget([
                                'links' => $this->params['breadcrumbs'],
                                'options' => ['class' => 'breadcrumb bg-transparent px-0 mb-4'],
                            ]) ?>
                        <?php endif; ?>
                        <?= Alert::widget() ?>
                        <?= $content ?>
                    </div>
                </main>
            </div>
        </div>
    </div>

    <footer class="admin-footer">
        <div class="container-fluid d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <p class="mb-0 text-muted">&copy; <?= Html::encode(Yii::$app->name) ?> <?= date('Y') ?></p>
            <p class="mb-0 text-muted">Powered by Yii Framework</p>
        </div>
    </footer>
</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage();
