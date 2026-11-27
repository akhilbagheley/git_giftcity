<!DOCTYPE html>
<html>

<head>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700&amp;display=swap"
        rel="stylesheet">
    <style>
        table {
            font-family: 'Poppins', sans-serif;
            border-collapse: collapse;
            width: 100%;
        }

        td,
        th {
            text-align: left;
            padding: 0px;
        }

        table.tableData th,
        table.tableData td {
            border: 1px solid rgba(0, 0, 0, 0.3);
            padding: 8px 0px;
            padding: 6px 11px;
            font-size: 10px;
            font-weight: 500;
        }

        table.tableData th {
            background: #501144;
            color: #fff;
        }

        table.tableData th {
            padding:6px 11px;
        }
    </style>
</head>

<body>
    <table style="width:100%; ">
        <tbody>
            <tr>
                <td>
                    <table style="width:100%;">
                        <thead>
                            <tr>
                                <th style="background-image:url('http://4.224.39.171/kumbh/assets/public/images/kumbh_header_banner.png');background-size: cover;padding: 10px 0px;background-position: center;background-repeat: no-repeat;border: #cccccc7d solid 1px;"
                                    colspan="10">
                                    <div class="bgImgHead">
                                        <h2 style="text-align:center;font-size: 18px;color: #6a0d0c;"><?= $this->lang->line('project_meta_tittle'); ?>
                                        </h2>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <table class="tableData">
                                        <tbody>
                                            <tr>
                                            </tr>
                                            <tr>
                                                <td colspan="10" style="padding: 11px 0px;border:none;">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="text-align: center;/* background: #99573d; */color: #272727;border: none;padding: 0px;"
                                                    colspan="10">
                                                    <h3 style="margin: 0px 0px 13px;font-size: 16px;font-weight: 600;">
                                                        <span style="display: block;border-bottom: 1px solid #ccc;"><i
                                                                style="font-style: normal; position: relative; padding: 0px 12px;background: #fff; width: 200px;display: block;margin-bottom: -10px; margin: 0 auto -10px auto;">Reports
                                                                By Activity</i></span>
                                                    </h3>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="10" style="border: none;"></td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <table class="tableData">
                                        <thead>
                                            <tr>
                                                <th rowspan="2" style="width: 33px;border-right: #ccc solid 1px;">S No.</th>
                                                <th rowspan="2" style="width: 156px;text-align: left;border-right: #ccc solid 1px;">Department Name
                                                </th>
                                                <th rowspan="2" style="width: 55px;border-right: #ccc solid 1px;">Project ID</th>
                                                <th rowspan="2" style="width: 134px;border-right: #ccc solid 1px;">Project Name</th>
                                                <th rowspan="2" style="width: 130px;border-right: #ccc solid 1px;">Total No. of Activities</th>
                                                <th rowspan="2" style="width: 134px;border-right: #ccc solid 1px;">Total No. of Activities not started</th>
                                                <th rowspan="2">Total No. of Activities in progress</th>
                                            </tr>
                                            <tr>
                                                <th style="border-right: #ccc solid 1px;">Total No. of Activities Completed</th>
                                                <th style="width: 10%;border-right: #ccc solid 1px;">As on today activities started</th>
                                                <th style="width: 10%;border-right: #ccc solid 1px;">Total no. of activities pertaining to other
                                                    departments</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>1</td>
                                                <td style="text-align: left;">Public Projects Department</td>
                                                <td>PWD_001</td>
                                                <td>Soraon Phoolpur Handia Road</td>
                                                <td>5</td>
                                                <td>0</td>
                                                <td>2</td>
                                                <td>3</td>
                                                <td>9</td>
                                                <td>1</td>
                                            </tr>
                                            <tr>
                                                <td>2</td>
                                                <td style="text-align: left;">Public Projects Department</td>
                                                <td>PWD_002</td>
                                                <td>Phaphamau Sahso Hanumanganj Road</td>
                                                <td>5</td>
                                                <td>0</td>
                                                <td>2</td>
                                                <td>3</td>
                                                <td>9</td>
                                                <td>1</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>
</body>

</html>