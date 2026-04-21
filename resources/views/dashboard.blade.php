@extends('layouts.master')

@section('styles')

@endsection

@section('content')

<div class="content">

    <!-- Start::main-content -->
    <div class="main-content">

        <!-- Page Header -->
        <div class="block justify-between page-header sm:flex">
            <div>
                <h3 class="text-gray-700 hover:text-gray-900 text-2xl font-medium"> Inicio</h3>
            </div>
           
        </div>
        <!-- Page Header Close -->

        <!-- Start::row-1 -->
        <div class="grid grid-cols-12 gap-x-5">
            <div class="col-span-12 xxl:col-span-9">
                <div class="grid grid-cols-12 gap-x-5">
                    <div class="col-span-12 xl:col-span-4">
                        <div class="box">
                            <div class="box-body space-y-4">
                                <div class="flex space-x-4 rtl:space-x-reverse justify-between items-center">
                                    <div>
                                        <p class="text-gray-500 text-base mb-2">Documentos totales</p>
                                        <div class="flex items-center">
                                            <h5 class="text-gray-800 text-2xl font-semibold">{{ $totalDocuments }}</h5>

                                        </div>
                                    </div>
                                    <div>
                                        <span class="avatar rounded-sm bg-primary/20 p-3 text-primary">
                                            <i class="ti ti-files text-xl leading-none"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-12 xl:col-span-4">
                        <div class="box">
                            <div class="box-body space-y-4">
                                <div class="flex space-x-4 rtl:space-x-reverse justify-between items-center">
                                    <div>
                                        <p class="text-gray-500 text-base mb-2">Total empleados</p>
                                        <div class="flex items-center">
                                            <h5 class="text-gray-800 text-2xl font-semibold">{{ $totalEmployees }}</h5>

                                        </div>
                                    </div>
                                    <div>
                                        <span class="avatar rounded-sm bg-secondary/20 p-3 text-secondary">
                                            <i class="ti ti-briefcase  text-xl leading-none"></i>
                                        </span>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    
                
                    <div class="col-span-12 lg:col-span-12">
                        <div class="box">
                            <div class="box-header">
                                <div class="flex">
                                    <h5 class="box-title my-auto">Subidas mensuales en {{ now()->year }}</h5>
                                    
                                </div>
                            </div>
                            <div class="box-body">
                                <div id="monthly-uploads"></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-span-12 lg:col-span-12">
                        <div class="box">
                            <div class="box-header">
                                <div class="flex">
                                    <h5 class="box-title my-auto">Documentos subidos por categoría</h5>
                                    
                                </div>
                            </div>
                            <div class="box-body">
                                <div id="documentsByCategory"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-span-12 xxl:col-span-3">
                <div class="box">
                    <div class="box-header flex justify-between">
                        <div class="box-title my-auto">
                            Actividad reciente
                        </div>
                    </div>
                    <div class="box-body">
                        <ul class="list-unstyled mb-0 crm-recent-activity">

                            @foreach($logs as $log)
                                <li class="crm-recent-activity-content">
                                    <div class="flex items-top">

                                        <!-- Punto de color -->
                                        <div class="ltr:mr-3 rtl:ml-3">
                                            <span class="avatar w-5 h-5 {{ $log->action->color() }} rounded-full inline-flex">
                                                <i class="ri-checkbox-blank-circle-fill leading-none text-xs opacity-50 mx-auto my-auto"></i>
                                            </span>
                                        </div>

                                        <!-- Contenido -->
                                        <div class="crm-timeline-content">

                                            <span class="font-semibold text-dark">
                                                {{ $log->action->label() }}
                                            </span>

                                            @if($log->subject_name ?? false)
                                                <span>
                                                    :
                                                    <span class="text-primary font-semibold">
                                                        {{ $log->subject_name }}
                                                    </span>
                                                </span>
                                            @endif

                                            {{-- Extra opcional --}}
                                            @if($log->description)
                                                <span class="block text-xs text-gray-500">
                                                    {{ $log->description }}
                                                </span>
                                            @endif

                                        </div>

                                        <!-- Tiempo -->
                                        <div class="flex-auto text-end">
                                            <span class="block text-gray-500 text-xs opacity-70">
                                                {{ $log->created_at->diffForHumans() }}
                                            </span>
                                        </div>

                                    </div>
                                </li>
                            @endforeach

                        </ul>
                    </div>
                </div>
            </div>
        </div>
  
    </div>
    <!-- Start::main-content -->

</div>

@endsection

@section('scripts')

<!-- APEX CHARTS JS -->
<script src="{{asset('build/assets/libs/apexcharts/apexcharts.min.js')}}"></script>
<script>
    let data_documentsByMonth = @json($documentsByMonthResult);
    var options = {
          series: [{
          name: 'Documentos',
          data: data_documentsByMonth
        }],
          chart: {
          height: 350,
          type: 'bar',
        },
        plotOptions: {
          bar: {
            borderRadius: 10,
            dataLabels: {
              position: 'top', // top, center, bottom
            },
          }
        },
        dataLabels: {
          enabled: true,
          formatter: function (val) {
            return val;
          },
          offsetY: -20,
          style: {
            fontSize: '12px',
            colors: ["#304758"]
          }
        },
        
        xaxis: {
          categories: ["Ene", "Feb", "Mar", "Abr", "May", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic"],
          position: 'bottom',
          axisBorder: {
            show: false
          },
          axisTicks: {
            show: false
          },
          crosshairs: {
            fill: {
              type: 'gradient',
              gradient: {
                colorFrom: '#D8E3F0',
                colorTo: '#BED1E6',
                stops: [0, 100],
                opacityFrom: 0.4,
                opacityTo: 0.5,
              }
            }
          },
          tooltip: {
            enabled: false,
          }
        },
        yaxis: {
          axisBorder: {
            show: false
          },
          axisTicks: {
            show: false,
          },
        
        }
        };

        var chart = new ApexCharts(document.querySelector("#monthly-uploads"), options);
        chart.render();
</script>

<script>
const options2 = {
    chart: {
        type: 'bar',
        height: 350
    },
    series: [{
        name: 'Documentos',
        data: @json($categoriesData)
    }],
    xaxis: {
        categories: @json($categoriesLabels),
         position: 'bottom',
          axisBorder: {
            show: false
          },
          axisTicks: {
            show: false
          },
          crosshairs: {
            fill: {
              type: 'gradient',
              gradient: {
                colorFrom: '#D8E3F0',
                colorTo: '#BED1E6',
                stops: [0, 100],
                opacityFrom: 0.4,
                opacityTo: 0.5,
              }
            }
          },
          tooltip: {
            enabled: false,
          }
    },
    colors: ['#28a745'],
   
    yaxis: {
          axisBorder: {
            show: false
          },
          axisTicks: {
            show: false,
          },
        
        },
     plotOptions: {
          bar: {
            borderRadius: 10,
            dataLabels: {
              position: 'top', // top, center, bottom
            },
          }
        },
        dataLabels: {
          enabled: true,
          formatter: function (val) {
            return val;
          },
          offsetY: -20,
          style: {
            fontSize: '12px',
            colors: ["#304758"]
          }
        },
};

const chart2 = new ApexCharts(document.querySelector("#documentsByCategory"), options2);
chart2.render();
</script>
<!-- INDEX JS -->
@vite('resources/assets/js/index-9.js')


@endsection