@extends('layout.admin.app')
@section('content')
    {{-- resources/views/admin/index.blade.php --}}

    <!-- Begin Page Content -->
    <div class="container-fluid">
        <!-- Page Heading -->
        <h1 class="h3 mb-4 text-gray-800">{{ $title }}</h1>
        <div class="col-12 mb-3">
            <div class="row">
                <div class="col-xl-8 col-md-6">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-dark">Aset Berdasarkan Lokasi</h6>
                        </div>
                        <div class="card-body">
                            <canvas id="myChartDough" width="200" height="400" style="max-height: 400px;"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-4">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-dark">Aset Berdasarkan Status</h6>
                        </div>
                        <div class="card-body">
                            <canvas id="myChartDough2" width="200" height="400" style="max-height: 400px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-dark">Grafik Aset</h6>
                </div>
                <div class="card-body">
                    <canvas id="myChartBar" width="200" height="400" style="max-height: 400px;"></canvas>
                </div>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->

    @php
        // looping data
        $record = $jabl;
        $datax = [];
        foreach ($record as $row) {
            $datax['label'][] = $row->lokasi_nama . ' ' . $row->lokasi_ruangan . ' - ' . $row->lokasi_lantai;
            $datax['data'][] = (int) $row->jml;
        }
        $datax['chart_data'] = json_encode($datax);
        // looping data
        $record2 = $jabs;
        $datax2 = [];
        foreach ($record2 as $row) {
            $datax2['label'][] = $row->status_name;
            $datax2['data'][] = (int) $row->jml;
        }
        $datax2['chart_data2'] = json_encode($datax2);
    @endphp

    <script>
        var myChart = new Chart("myChartBar", {
            type: "line",
            data: {
                labels: ["Januari", "Febuary", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September",
                    "October", "November", "Desember"
                ],
                datasets: [{
                    label: 'Aset Yang Aktif',
                    data: [
                        {{ $dcl1['Januari'] }},
                        {{ $dcl1['Febuary'] }},
                        {{ $dcl1['Maret'] }},

                        {{ $dcl1['April'] }},
                        {{ $dcl1['Mei'] }},
                        {{ $dcl1['Juni'] }},

                        {{ $dcl1['Juli'] }},
                        {{ $dcl1['Agustus'] }},
                        {{ $dcl1['September'] }},

                        {{ $dcl1['October'] }},
                        {{ $dcl1['November'] }},
                        {{ $dcl1['Desember'] }},

                    ],
                    backgroundColor: "rgb(221, 74, 72)",
                    borderColor: 'rgb(221, 74, 72)',
                }, {
                    label: 'Aset Yang Mutasi',
                    data: [
                        {{ $dcl2['Januari'] }},
                        {{ $dcl2['Febuary'] }},
                        {{ $dcl2['Maret'] }},

                        {{ $dcl2['April'] }},
                        {{ $dcl2['Mei'] }},
                        {{ $dcl2['Juni'] }},

                        {{ $dcl2['Juli'] }},
                        {{ $dcl2['Agustus'] }},
                        {{ $dcl2['September'] }},

                        {{ $dcl2['October'] }},
                        {{ $dcl2['November'] }},
                        {{ $dcl2['Desember'] }},

                    ],
                    backgroundColor: "rgb(151, 191, 180)",
                    borderColor: 'rgb(151, 191, 180)',
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                animations: {
                    tension: {
                        duration: 1000,
                        easing: 'linear',
                        from: 1,
                        to: 0,
                        loop: true
                    }
                }
            }
        });

        //get chart canvas
        var cData = JSON.parse(`{!! $datax['chart_data'] !!}`);
        var ctx = $("#myChartDough");
        var chart1 = new Chart(ctx, {
            type: "doughnut",
            data: {
                labels: cData.label,
                datasets: [{
                    label: 'data-1',
                    data: cData.data,
                    backgroundColor: ["#DC143C", "#F4A460", "#1D7A46", "#DACC96", "#F14A16", "#99A799"]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            },
        });

        //get chart canvas
        var cData2 = JSON.parse(`{!! $datax2['chart_data2'] !!}`);
        var ctx2 = $("#myChartDough2");
        var chart2 = new Chart(ctx2, {
            type: "doughnut",
            data: {
                labels: cData2.label,
                datasets: [{
                    label: 'data-1',
                    data: cData2.data,
                    backgroundColor: ["#9ECCA4", "#A9A9A9"]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            },
        });
    </script>
@endsection
