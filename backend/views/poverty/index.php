<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use backend\models\Poverty;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Poverty Records Management';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="poverty-index">
    
    <div class="page-hero">
        <h1>🏥 Poverty Records Management</h1>
        <p>Manage and track poverty assistance records for NGO beneficiaries</p>
    </div>

    <div class="btn-action-group">
        <?= Html::a('<i class="fas fa-plus-circle"></i> Create New Record', ['create'], ['class' => 'btn btn-success text-white']) ?>
        <?= Html::a('<i class="fas fa-chart-bar"></i> View Statistics', ['statistics'], ['class' => 'btn btn-info text-white']) ?>
    </div>

    <?php Pjax::begin(['enablePushState' => false]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'options' => ['class' => 'grid-view'],
        'tableOptions' => ['class' => 'table table-hover'],
        'columns' => [
            ['class' => 'yii\grid\SerialColumn', 'headerOptions' => ['style' => 'width: 50px;']],

            [
                'attribute' => 'name',
                'label' => '👤 Name',
                'value' => function($model) {
                    return Html::a(Html::encode($model->name), ['view', 'id' => $model->id], ['class' => 'fw-bold text-decoration-none']);
                },
                'format' => 'raw',
            ],
            [
                'attribute' => 'email',
                'label' => '📧 Email',
                'value' => function($model) {
                    return Html::a($model->email, 'mailto:' . $model->email);
                },
                'format' => 'raw',
            ],
            [
                'attribute' => 'phone',
                'label' => '📱 Phone',
            ],
            [
                'attribute' => 'poverty_level',
                'label' => '📊 Poverty Level',
                'value' => function($model) {
                    $levels = Poverty::getPovertyLevels();
                    $label = $levels[$model->poverty_level] ?? $model->poverty_level;
                    $class = 'poverty-badge badge-' . $model->poverty_level;
                    return Html::tag('span', $label, ['class' => $class]);
                },
                'format' => 'raw',
                'filter' => Poverty::getPovertyLevels(),
            ],
            [
                'attribute' => 'monthly_income',
                'label' => '💰 Monthly Income',
                'value' => function($model) {
                    return '<strong>$' . number_format($model->monthly_income, 2) . '</strong>';
                },
                'format' => 'raw',
            ],
            [
                'attribute' => 'family_size',
                'label' => '👨‍👩‍👧‍👦 Family Size',
                'value' => function($model) {
                    return $model->family_size . ' members';
                },
            ],
            [
                'attribute' => 'status',
                'label' => '🏷️ Status',
                'value' => function($model) {
                    $statuses = Poverty::getStatuses();
                    $label = $statuses[$model->status] ?? $model->status;
                    $class = 'poverty-badge badge-' . $model->status;
                    return Html::tag('span', $label, ['class' => $class]);
                },
                'format' => 'raw',
                'filter' => Poverty::getStatuses(),
            ],
            [
                'class' => 'yii\grid\ActionColumn',
                'headerOptions' => ['style' => 'width: 120px;'],
                'contentOptions' => ['class' => 'action-buttons'],
                'template' => '{view} {update} {delete}',
                'buttons' => [
                    'view' => function($url, $model) {
                        return Html::a('<i class="fas fa-eye"></i>', $url, [
                            'title' => 'View Details',
                            'class' => 'btn btn-sm btn-info text-white',
                        ]);
                    },
                    'update' => function($url, $model) {
                        return Html::a('<i class="fas fa-edit"></i>', $url, [
                            'title' => 'Edit Record',
                            'class' => 'btn btn-sm btn-warning text-white',
                        ]);
                    },
                    'delete' => function($url, $model) {
                        return Html::a('<i class="fas fa-trash"></i>', $url, [
                            'title' => 'Delete Record',
                            'class' => 'btn btn-sm btn-danger',
                            'data' => [
                                'confirm' => 'Are you sure you want to delete this record?',
                                'method' => 'post',
                            ]
                        ]);
                    }
                ],
            ],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
