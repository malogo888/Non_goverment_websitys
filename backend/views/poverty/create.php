<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\models\Poverty */

$this->title = 'Create New Poverty Record';
$this->params['breadcrumbs'][] = ['label' => 'Poverty Records', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

?>

<div class="form-container">
    <div class="form-header">
        <h1><i class="fas fa-plus-circle"></i> Create New Poverty Record</h1>
        <p>Register a new beneficiary in the poverty assistance system</p>
    </div>

    <div class="form-body">
        <?= $this->render('_form', ['model' => $model]) ?>
    </div>
</div>
