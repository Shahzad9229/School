<!DOCTYPE html>
<html lang="en">

@include('partials.head')

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    <!-- Navbar -->
    @include('partials.navbar')

    <!-- Sidebar -->
    @include('partials.sidebar')

    <!-- ========================= -->
    <!-- CONTENT -->
    <!-- ========================= -->
    <section class="content">

        <div class="container-fluid">

            <!-- ===================== -->
            <!-- FIRST ROW -->
            <!-- ===================== -->
            <div class="row pt-3">

                <!-- Students -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info shadow">
                        <div class="inner">
                            <h3>{{ $totalStudents }}</h3>
                            <p>Total Students</p>
                            <small>
                                Present: {{ $todayPresent ?? 0 }} |
                                Absent: {{ $todayAbsent ?? 0 }} |
                                Leave: {{ $todayLeave ?? 0 }}
                            </small>
                        </div>
                        <div class="icon">
                            <i class="ion ion-bag"></i>
                        </div>
                        <a href="{{ route('students.index') }}" class="small-box-footer">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Fee -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success shadow">
                        <div class="inner">
                            <h3>Rs Rs {{ ($grandTotal ?? 0) + ($totalAdmissionFee ?? 0) }}</h3>
                            <p>Monthly Collection</p>
                            <small>
                                Fee: Rs {{ $totalFee ?? 0 }} |
                                Fine: Rs {{ $totalFine ?? 0 }}|
                                Admission: RS {{ $totalAdmissionFee ?? 0 }}
                            </small>
                        </div>
                        <div class="icon">
                            <i class="ion ion-stats-bars"></i>
                        </div>
                        <a href="#" class="small-box-footer">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Salary -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning shadow">
                        <div class="inner">
                            <h3>Rs {{ $totalSalary ?? 0 }}</h3>
                            <p>Total Salary Paid</p>
                            <small>
                                Teacher: Rs {{ $totalTeacherSalary ?? 0 }} |
                                Staff: Rs {{ $totalStaffSalary ?? 0 }}
                            </small>
                        </div>
                        <div class="icon">
                            <i class="ion ion-cash"></i>
                        </div>
                        <a href="#" class="small-box-footer">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Teachers -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger shadow">
                        <div class="inner">
                            <h3>{{ $totalTeachers }}</h3>
                            <p>Total Teachers</p>
                            <small>
                                Present: {{ $teacherPresent ?? 0 }} |
                                Leave: {{ $teacherLeave ?? 0 }} |
                                Absent: {{ $teacherAbsent ?? 0 }}
                            </small>
                        </div>
                        <div class="icon">
                            <i class="ion ion-person"></i>
                        </div>
                        <a href="{{ route('teachers.list') }}" class="small-box-footer">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

            </div>

            <!-- ===================== -->
            <!-- SECOND ROW -->
            <!-- ===================== -->
            <div class="row mt-3">

                <!-- Staff -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info shadow">
                        <div class="inner">
                            <h3>{{ $totalStaff }}</h3>
                            <p>Total Staff</p>
                            <small>
                                Present: {{ $staffPresent ?? 0 }} |
                                Absent: {{ $staffAbsent ?? 0 }} |
                                Leave: {{ $staffLeave ?? 0 }}
                            </small>
                        </div>
                        <div class="icon">
                            <i class="ion ion-briefcase"></i>
                        </div>
                        <a href="{{ route('staff.list') }}" class="small-box-footer">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Expense -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success shadow">
                        <div class="inner">
                            <h3>Rs {{ $totalExpense ?? 0 }}</h3>
                            <p>Total Expense</p>
                            <small>
                                Works: Rs {{ $totalWorks ?? 0 }} |
                                Utility: Rs {{ $totalUtilities ?? 0 }}
                            </small>
                        </div>
                        <div class="icon">
                            <i class="ion ion-calculator"></i>
                        </div>
                        <a href="#" class="small-box-footer">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Profit -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning shadow">
                        <div class="inner">
                            <h3>
                                Rs {{ ($grandTotal ?? 0) +($totalAdmissionFee ?? 0)- ($totalSalary ?? 0) - ($totalExpense ?? 0) }}
                            </h3>
                            <p>Profit (This Month)</p>
                            <small>
                                Income: Rs {{ ($grandTotal ?? 0) +($totalAdmissionFee ?? 0) }} |
                                Salary: Rs {{ $totalSalary ?? 0 }} |
                                Expense: Rs {{ $totalExpense ?? 0 }}
                            </small>
                        </div>
                        <div class="icon">
                            <i class="ion ion-pie-graph"></i>
                        </div>
                        <a href="#" class="small-box-footer">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Sanction Strength -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger shadow">
                        <div class="inner">
                            <h3>64</h3>
                            <p>Sanction Strength</p>
                            <small>Total Strength: 64</small>
                        </div>
                        <div class="icon">
                            <i class="ion ion-person-stalker"></i>
                        </div>
                        <a href="{{ route('sanction.proforma') }}" class="small-box-footer">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
</div>

            

            <!-- ===================== -->
            <!-- SCHOOL IMAGE SECTION -->
            <!-- ===================== -->
             <div class=row>
            <div class="col-12">

                    
                                    <img src="{{ asset('admin/dist/img/school1.jpg') }}"
                                         alt="School Image"
                                         class="img-fluid rounded-4 shadow-sm w-100"
                                         style="
                                            height: 1000px;
                                            object-fit: contain;
                                            background: #f8f9fa;
                                         ">

                                

                   

                </div>

            </div>

        </div>

    </section>

    <!-- Footer -->
    @include('partials.footer')

</div>

@include('partials.scripts')

</body>
</html>