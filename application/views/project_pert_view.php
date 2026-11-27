<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Project Plan Pdf</title>
    <link rel="icon" href="<?= base_url('assets/images/favicon.png') ?>" type="image/x-icon" />
    <!-- Bootstrap Css -->
    <link href="<?= base_url('assets/public/css/bootstrap.min.css'); ?>" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="<?= base_url('new_assets/css/new_dashboard_style.css'); ?>" />
    <!-- Icons Css -->
    <link href="<?= base_url('new_assets/css/font-awesome.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('assets/public/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('new_assets/css/all.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/bootstrap-icons.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('assets/public/css/sweetalert2.min.css')?>" rel="stylesheet" type="text/css" /> 
    <style>
        /* body {
            background: var(--highcharts-background-color);
            color: var(--highcharts-neutral-color-100);
        }

        #container {
            max-width: 800px;
            min-width: 360px;
            margin: 0 auto;
            height: 600px;
        } */
    </style>
</head>
<body>
<div id="container" style="height:300%!important;overflow-y: scroll;"></div>
<script src="https://simhasthpmis.in/assets/public/js/jquery.min.js"></script>
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/treemap.js"></script>
<script src="https://code.highcharts.com/modules/treegraph.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>
<script src="https://code.highcharts.com/themes/adaptive.js"></script>
<script src="https://code.highcharts.com/modules/networkgraph.js"></script>

<script>
// const data = JSON.parse('<=json_encode($tree)?>');

// Highcharts.chart('container', {
//     title: {
//         text: '<?= $project->project_title ?>'
//     },
//     series: [
//         {
//             type: 'treegraph',
//             data,
//             tooltip: {
//                 pointFormat: '{point.name}'
//             },
//             marker: {
//                 symbol: 'rect',
//                 width: '25%'
//             },
//             borderRadius: 10,
//             dataLabels: {
//                 pointFormat: '{point.name}',
//                 style: {
//                     whiteSpace: 'nowrap',
//                     // color:'{point.colors}'
//                 }
//             },
//             levels: [
//                 {
//                     level: 1,
//                     levelIsConstant: false
//                 },
//                 {
//                     level: 2,
//                     colorByPoint: true
//                 },
//                 {
//                     level: 3,
//                     colorVariation: {
//                         key: 'brightness',
//                         to: -0.5
//                     }
//                 },
//                 {
//                     level: 4,
//                     colorVariation: {
//                         key: 'brightness',
//                         to: 0.5
//                     }
//                 }
//             ]
//         }
//     ]
// });


Highcharts.chart('container', {
    chart: {
        type: 'networkgraph',
        marginTop: 50
    },

    title: {
        text: '<?= $project->project_title ?>'
    },

    plotOptions: {
        networkgraph: {
            keys: ['from', 'to'],
            layoutAlgorithm: {
                enableSimulation: false,
                linkLength: 150
            }
        }
    },

    series: [{
        dataLabels: {
            enabled: true,
            allowOverlap: true,
            formatter: function () {
                return this.point.name || this.point.id;
            }
        },

        marker: {
            radius: 30
        },

        data: <?= json_encode($links) ?>,

        nodes: <?= json_encode($nodes) ?>
    }]
});

</script>

</body>
</html>
