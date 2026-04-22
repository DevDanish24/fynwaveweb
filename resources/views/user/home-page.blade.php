@extends('user/include.layout')
@php
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

$mobile = Session::get('mobile', '');

$mobile=session('mobile');
$walletAmt=DB::table('add_moneys')->where('phone',$mobile) ->whereDate('created_at', Carbon::today())->sum('amount');
$commissionAmt=DB::table('getcommission')->where('retailermobile',$mobile) ->whereDate('created_at', Carbon::today())->sum('commission');
$tpayout=DB::table('cgpayout')->where('phone',$mobile) ->whereDate('created_at', Carbon::today())->sum('amount');

$DMTvalueAll=0;
    $countDMT=0;
            // Fetch data from 'cash_withdrawals'
    $transactionsDMTInstantPay  = DB::table('transactions_dmt_instant_pay')->where('remitter_mobile_number',$mobile) ->whereDate('created_at', Carbon::today())->get();
   
    foreach ($transactionsDMTInstantPay  as $transaction)  {
        $responseData = json_decode($transaction->response_data, true);
                        $payableValue=0;

        if(isset($responseData['statuscode']) && $responseData['statuscode'] == 'TXN')
        {
            $payableValue = (float)($responseData['data']['txnValue'] ?? 0);
            $DMTvalueAll += $payableValue;
            $countDMT +=1;
          
        }
    }

	$BBPSvalueAll=0;
    $countBBPS=0;
            // Fetch data from 'cash_withdrawals'
    $transactionsDMTInstantPay  = DB::table('utility_payments')->where('mobile',$mobile) ->whereDate('created_at', Carbon::today())->get();
   
    foreach ($transactionsDMTInstantPay  as $transaction)  {
        $responseData = json_decode($transaction->response_body, true);
                        $payableValue=0;

        if (
    (isset($responseData['data']['status']) && $responseData['data']['status'] === "SUCCESS") ||
    (isset($responseData['statuscode']) && in_array($responseData['statuscode'], ['TXN', 'TUP']))
)
        {
           
			$payableValue = isset($responseData['data']['txnValue'])
    ? (float)$responseData['data']['txnValue']
    : ((isset($transaction->transaction_amount)) ? (float)$transaction->transactionAmount : 0);
            $BBPSvalueAll += $payableValue;
            $countBBPS +=1;
          
        }
    }


    $valueAll=0;
    $countAEPS=0;
            // Fetch data from 'cash_withdrawals'
    $cashWithdrawals = DB::table('cash_withdrawals')->where('mobile',$mobile	) ->whereDate('created_at', Carbon::today())->get();
    foreach ($cashWithdrawals as $withdrawal) {
        $responseData = json_decode($withdrawal->response_data, true);
        $payableValue=0;

        if(isset($responseData['statuscode']) && $responseData['statuscode'] == 'TXN')
        {
            $payableValue = (float)($responseData['data']['transactionValue'] ?? 0);
            $valueAll += $payableValue;
            $countAEPS +=1;
        }
}

$total_trans=$valueAll+$DMTvalueAll+$BBPSvalueAll;


//dd($total_trans,$DMTvalueAll,$valueAll);

@endphp
@section('custom-css')
<style>
    .service-icon
    {
        width: 100%;
    }
    /* .service-text
    {
        text-align: center;
        font-size: 15px
    } */
    .card-img {
        display: flex;
        justify-content: center;  /* Center horizontally */
        align-items: center;      /* Center vertically */
    }

    /* Responsive behavior on mobile screens */
    @media (max-width: 600px) {
        .service-icon {
            width: 50%;
        }
    }
	

	.news-ticker {
        overflow: hidden;
        white-space: nowrap;
        display: flex;
        align-items: center;
    }

	.gradient-aeps {
        background: linear-gradient(45deg, #ff416c, #ff4b2b);
    }

    .gradient-dmt {
        background: linear-gradient(45deg, #616668, #6b6464);
    }

    .gradient-recharge {
        background: linear-gradient(45deg, #ff9a9e, #fad0c4);
    }

    .gradient-bill {
        background: linear-gradient(45deg, #a18cd1, #fbc2eb);
    }

    .gradient-payout {
        /* background: linear-gradient(45deg, #f6d365, #fda085); */
		background: linear-gradient(135deg, #3b2d29, #000000); /* Adjust gradient as per your theme */
    	color: white;
    }

    .service-text {
        font-size: 1rem;
        font-weight: 600;
		text-align: center;
    }

	.service-textm {
        font-size: 0.7rem;
        font-weight: 400;
		text-align: center;
    }


	.fixed-card {
		height: 100px; /* Set a uniform height */
		display: flex;
		flex-direction: column;
		justify-content: center;
		align-items: center;
		text-align: center;
		border-radius: 10px; /* Optional: Adds smooth rounded corners */
	}

	.card-body {
		display: flex;
		flex-direction: column;
		justify-content: center;
		align-items: center;
	}

	/* Responsive Design */
	@media (max-width: 992px) { /* Tablets and below */
		.fixed-card {
			height: 120px;
		}
	}

	@media (max-width: 768px) { /* Mobile screens */
		.col-lg-2 {
			flex: 0 0 48%; /* Adjust width to fit two cards per row */
			max-width: 48%;
		}
		.fixed-card {
			height: 120px;
		}
	}

	@media (max-width: 576px) { /* Small mobile screens */
		.col-lg-2 {
			flex: 0 0 100%; /* Full width for small devices */
			max-width: 100%;
		}
		.fixed-card {
			height: 115px;
		}
	}

	.dynamic-service-card {
		width: 100%;
		height: 130px; /* Fixed height */
		display: flex;
		align-items: center;
		justify-content: center;
		text-align: center;
		border-radius: 8px;
		overflow: hidden;
		/* background: linear-gradient(135deg, #ff7eb3, #ff758c); */
	}

	.dynamic-service-card .card-body {
		padding: 10px;
		display: flex;
		flex-direction: column;
		align-items: center;
		justify-content: center;
	}

	.dynamic-service-card .card-img {
		width: 60px; /* Fixed width */
		height: 60px; /* Fixed height */
		display: flex;
		align-items: center;
		justify-content: center;
	}

	.dynamic-service-card .card-img img {
		max-width: 100%;
		max-height: 100%;
		object-fit: contain; /* Ensures the image is not stretched */
	}

	/* Responsive Styles */
	@media (max-width: 1200px) {
		.dynamic-service-card {
			height: 130px;
		}
		
		.dynamic-service-card .card-img {
			width: 55px;
			height: 55px;
		}

		.dynamic-service-card .service-text {
			font-size: 13px;
		}
	}

	@media (max-width: 992px) {
		.dynamic-service-card {
			height: 120px;
		}

		.dynamic-service-card .card-img {
			width: 50px;
			height: 50px;
		}
	}

	@media (max-width: 768px) {
		.dynamic-service-card {
			height: 120px;
		}

		.dynamic-service-card .card-img {
			width: 45px;
			height: 45px;
		}
	}

	@media (max-width: 576px) {
		.dynamic-service-card {
			height: 110px;
		}

		.dynamic-service-card .card-img {
			width: 40px;
			height: 40px;
		}
	}

	/* Gradient Colors for Each BBPS Service */
	.gradient-insurance {
		background: linear-gradient(135deg, #616668, #6b6464);
		color: white;
	}

	.gradient-postpaid {
		background: linear-gradient(135deg, #616668, #6b6464);
		color: white;
	}

	.gradient-credit {
		background: linear-gradient(135deg, #616668, #6b6464);
		color: white;
	}

	.gradient-electricity {
		background: linear-gradient(135deg, #616668, #6b6464);
		color: white;
	}

	.gradient-water {
		background: linear-gradient(135deg, #616668, #6b6464);
		color: white;
	}

	.gradient-gas {
		background: linear-gradient(135deg, #616668, #6b6464);
		color: white;
	}

	.fixed-card:hover {
		transform: scale(1.05);
	}

    .dynamic-service-card:hover {
        transform: scale(1.05);
	}
	.raise-ticket-btn {
    position: fixed;
    bottom: 25px;
    right: 25px;
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #2270B3 , #474747 );
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    z-index: 9999;
    transition: transform 0.3s ease, background 0.3s ease;
    cursor: pointer;
}

.raise-ticket-btn:hover {
    transform: scale(1.1);
    background: linear-gradient(135deg, #474747, #2270B3 );
    text-decoration: none;
    color: white;
}


</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

@php
$customer = session('customer');
$role=session('role');
//$latest_new=selsect (latest_news) from  contacts where id =1;
@endphp
@php
    $customer = session('customer');
    $role = session('role');
    $latest_new = \App\Models\Contact::where('id', 1)->value('latest_news');
    $emr = \App\Models\Contact::where('id', 1)->value('emergency_update');
@endphp

@php
// Fetch only active services inside Blade
$services = \App\Models\OtherService::where('status', 1)->get();
@endphp
@endsection
@section('content')


<div class="container-xxl flex-grow-1 container-p-y justify-content-center align-items-center">
    <div class="row">
        <div class="col-lg-12 mb-lg-4 mb-3 order-0">
            <!-- <div class="card">
            <marquee class="text-dark">
                {{ $emr}}
            </marquee>
            <div class="d-flex align-items-end row">
                <div class="col-sm-7">
                <div class="card-body">
                    
                    @if($role==="distibuter")
                                
                                <h5 class="card-title text-primary"><b>Welcome Distributor</b></h5>

                            @endif
                    <?php
					// Set the time zone to India
					date_default_timezone_set('Asia/Kolkata');

					// Get the current hour in 24-hour format
					$currentHour = date('H');

					// Initialize the greeting variable
					$greeting = '';

					// Determine the greeting based on the current hour
					if ($currentHour < 12) {
						$greeting = 'Good Morning';
					} elseif ($currentHour < 17) {
						$greeting = 'Good Afternoon';
					} else {
						$greeting = 'Good Evening';
					}

					// Display the greeting
					//  echo $greeting;
					?>
                
                    <h5 class="card-title text-primary">{{ $greeting }} ! {{$customer->name }}!  🎉</h5>
                    <p class="mb-4">
                    Wallet <span class="fw-bold"> ₹{{session('balance') }}</span> 
                    </p>
                    {{-- <span class="me-3 mb-2 mb-md-0"><b>RT Code:</b> {{$customer->username}}</span> --}}
                    <span class="align-middle me-3 mb-2 mb-md-0"><b>HelpLine No:</b>+91-9522327969</span>
                    <span class="align-middle me-3 mb-2 mb-md-0"><b>e-Mail:</b>info@ OneUpaypvtltd.com</span>

                </div>
                </div>
                <div class="col-sm-5 text-center text-sm-left">
                <div class="card-body pb-0 px-0 px-md-4">
                    <img
                    src="../assets/img/illustrations/man-with-laptop.gif"
                    height="140"
                    alt="View Badge User"
                    data-app-dark-img="illustrations/man-with-laptop-dark.png"
                    data-app-light-img="illustrations/man-with-laptop-light.png"
                    />
                </div>
                </div>
            </div>
            
            </div> -->
            <!-- <div class="card mt-1">
            <p class="h3 m-1 text-start"><span class="text-success1">Latest</span> <span class="text-info1">News</span></p>
            <marquee class="text-dark h5" style="color:black">
                {{$latest_new}}
            </marquee>
            
        </div> -->
		<!-- Raise Ticket Floating Button -->
		{{-- <a href="{{ route('applySupport') }}" 
		class="raise-ticket-btn" 
		title="Raise Support Ticket">
			<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="white" viewBox="0 0 24 24">
				<path d="M21 5v2a2 2 0 0 0 0 4v2a2 2 0 0 0 0 4v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2a2 2 0 0 0 0-4v-2a2 2 0 0 0 0-4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2ZM7 7h2v2H7V7Zm0 4h2v2H7v-2Zm0 4h2v2H7v-2Z"/>
			</svg>
		</a> --}}
		


		<a href="{{ route('applySupport') }}" 
		class="raise-ticket-btn" 
		title="Raise Support Ticket">
		<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="white" viewBox="0 0 24 24">
			<path d="M21 5v2a2 2 0 0 0 0 4v2a2 2 0 0 0 0 4v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2a2 2 0 0 0 0-4v-2a2 2 0 0 0 0-4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2ZM7 7h2v2H7V7Zm0 4h2v2H7v-2Zm0 4h2v2H7v-2Z"/>
		</svg>
		<span class="hover-text">Raise Support Ticket</span>
		</a>

		<style>
		.raise-ticket-btn {

		}

		.hover-text {
		position: absolute;
		right: 100%; /* Position to the left of the button */
		top: 50%;
		transform: translateY(-50%); /* Vertically center */
		background-color: #333;
		color: white;
		padding: 5px 8px;
		border-radius: 4px;
		font-size: 12px;
		white-space: nowrap;
		opacity: 0;
		visibility: hidden;
		transition: opacity 0.2s, visibility 0.2s;
		z-index: 100;
		pointer-events: none;
		margin-right: 8px; /* Space between text and button */
		}

		.raise-ticket-btn:hover .hover-text {
		opacity: 1;
		visibility: visible;
		}
		</style>


		<div class="card p-1 shadow-sm border-0 d-none d-md-block">
			<p class="h4 m-1 text-start"></p>
			<div class="news-ticker">
				<marquee class="text-dark h5">
					<span class="text-danger fw-bold">Notification :</span> {{$latest_new}}
				</marquee>
			</div>
		</div>
		
    </div>
    <!-- <div class="container"> -->

		<style>
			/* Hide mobile view on larger screens */
			.mobile-view {
				display: none;
			}
			
			/* Hide web view on mobile screens */
			@media (max-width: 768px) {
				.web-view {
					display: none;
				}
				.mobile-view {
					display: block;
				}
			}
			/* Common card style */
.fixed-card {
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  transition: transform 0.3s ease;
   

}


.fixed-card:hover {
  transform: translateY(-5px);
}

/*Fynwave Inspired Gradients */
.gradient-credit {
 background: linear-gradient(
    to right,
     #2270B3 0%,
       #474747 100%
);
  color: #fff;
}
.gradient-electricity {
 background: linear-gradient(
    to right,
 #2270B3 0%,
       #474747 100%
);
  color: #fff;
}
.gradient-dmt {
 background: linear-gradient(
    to right,
  #2270B3 0%,
       #474747 100%
);
  color: #fff;
}
.gradient-water {
  background: linear-gradient(
    to right,
 #2270B3 0%,
       #474747 100%
);
  color: #fff;

}

			</style>
			
			<!-- Web View (Visible on larger screens) -->
			<div class="web-view">
				<div class="row mb-3">
					<div class="col-lg-3 col-md-4 col-6 mb-4">
						<div class="card gradient-credit fixed-card">
							<div class="card-body">
								<a href="#">
									<h3 class="card-title mb-2 service-text text-white">Today Transactions</h3>
									{{-- <h3 class="card-title mb-2 service-text">₹ {{$total_trans}}</h3> --}}
									<h3 class="card-title mb-2 service-text text-white">₹ {{$total_trans}}</h3>
								</a>
							</div>
						</div>
					</div>
					<div class="col-lg-3 col-md-4 col-6 mb-4">
						<div class="card gradient-electricity fixed-card">
							<div class="card-body">
								<a href="#">
									<h3 class="card-title mb-2 service-text text-white">Today Payout</h3>
									<h3 class="card-title mb-2 service-text text-white">₹ {{$tpayout}}</h3>
								</a>
							</div>
						</div>
					</div>
					<div class="col-lg-3 col-md-4 col-6 mb-4">
						<div class="card gradient-dmt fixed-card">
							<div class="card-body">
								<a href="#">
									<h3 class="card-title mb-2 service-text text-white">Wallet TopUp</h3>
									<h3 class="card-title mb-2 service-text text-white">₹ {{$walletAmt}}</h3>
									{{-- <h3 class="card-title mb-2 service-text">₹ 0.00</h3> --}}
								</a>
							</div>
						</div>
					</div>
					<div class="col-lg-3 col-md-4 col-6 mb-4">
						<div class="card gradient-water fixed-card">
							<div class="card-body">
								<a href="#">
									<h3 class="card-title mb-2 service-text text-white">Today Earning</h3>
									<h3 class="card-title mb-2 service-text text-white">₹ {{$commissionAmt}}</h3>
									{{-- <h3 class="card-title mb-2 service-text">₹ 0.00</h3> --}}
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
			

<!-- Mobile View (Visible on smaller screens) -->
<style>
	/* Reduce overall card size */
	.mobile-view .card {
		padding: 2px; /* Reduce card padding */
		font-size: 12px;
		height: auto; /* Auto height based on content */
		padding-left: 2px;
		padding-right: 2px;
		width: 60%; /* Reduce card width */
		margin: 0 auto; /* Center the card */
	}

	/* Reduce padding inside the card body */
	.mobile-view .card-body {
		padding: 10px; /* Minimize padding */
		margin: 5px;
	}

	/* Reduce heading and text size */
	.mobile-view .card-title {
		font-size: 10px;
		margin-bottom: 2px; /* Reduce spacing */
	}

	.mobile-view p {
		font-size: 12px;
		margin-bottom: 0; /* Remove extra margin */
	}

	/* Adjust width on smaller screens */
	@media (max-width: 576px) { 
		.mobile-view .card {
			width: 85%; /* Even smaller width on extra small screens */
		}
	}
</style>

<!-- Mobile View (Visible on smaller screens) -->
<div class="mobile-view">
	<div class="row">
		<div class="col-6 mb-2">
			<div class="card gradient-credit fixed-card">
				<div class="card-body text-center">
					<a href="#">
						<h6 class="card-title service-text">Today Transactions</h6>
						<p class="small">₹ {{$total_trans}}</p>
						<!-- <p class="small">₹ 0.00</p> -->
					</a>
				</div>
			</div>
		</div>
		<div class="col-6 mb-2">
			<div class="card gradient-electricity fixed-card">
				<div class="card-body text-center">
					<a href="#">
						<h6 class="card-title service-text">Today Payout</h6>
						<p class="small">₹ 0.00</p>
					</a>
				</div>
			</div>
		</div>
		<div class="col-6 mb-2">
			<div class="card gradient-dmt fixed-card">
				<div class="card-body text-center">
					<a href="#">
						<h6 class="card-title service-text">Wallet TopUp</h6>
						<p class="small">₹ {{$walletAmt}}</p> 
						<!-- <p class="small">₹ 0.00</p> -->
					</a>
				</div>
			</div>
		</div>
		<div class="col-6 mb-2">
			<div class="card gradient-water fixed-card">
				<div class="card-body text-center">
					<a href="#">
						<h6 class="card-title service-text">Today Earning</h6>
						<p class="small">₹ {{$commissionAmt}}</p>
						<!-- <p class="small">₹ 0.00</p> -->
					</a>
				</div>
			</div>
		</div>
	</div>
</div>

	
	
	
<script>
	document.addEventListener("DOMContentLoaded", function () {
		function handleResponsiveView() {
			if (window.innerWidth <= 768) {
				document.getElementById("web-view").style.display = "none";
				document.getElementById("mobile-view").style.display = "block";
			} else {
				document.getElementById("web-view").style.display = "block";
				document.getElementById("mobile-view").style.display = "none";
			}
		}
	
		handleResponsiveView(); // Initial check
		window.addEventListener("resize", handleResponsiveView); // Check on resize
	});
</script>	


<style>
	@media (max-width: 767px) {
  .col-3 {
    flex: 0 0 25%;
    max-width: 25%;
  }
}

</style>


@if (session('role')=='Retailer')



<div id="web-view">
    <!-- Web view code (current desktop layout) -->

	<div class="row">
		<!-- <p class="h4 text-success1">Services</p>
		<p class="h5 text-info1">Look A glance towards services</p> -->
		   {{-- card start --}}
		<div class="col-lg-2 col-md-3 col-6 mb-4">
		  <div class="card gradient-aepss fixed-card">
			 <div class="card-body">
				  @if ($customer->mprecharge == 1  && $customer->balance >0 && $customer->status ==="active" && $customer->pin >0 && $packageData['code'] !=0)
					  <a href="{{route('mobileRecharge')}}">
						  <!-- <div class="card-title d-flex align-items-start justify-content-between">
							  <div class="card-img">
								  <img src="{{ asset('assets/img/icons/mobile_recharge.png') }}" class="service-icon" />
							  </div>
						  </div> -->
							<div class="card-title d-flex align-items-center justify-content-center">
							  <i class="fas fa-mobile-alt fa-3x text-dark"></i>
						  </div>
						  <h3 class="card-title mb-2 service-text">Recharge</h3>
					  </a>
				  @else
					  <a href="javascript:void(0);" onclick="showAlert('{{ $customer->name }}',{{ $customer->balance }},{{$customer->pin}});">
						  <!-- <div class="card-title d-flex align-items-start justify-content-between">
							  <div class="card-img">
								  <img src="{{ asset('assets/img/icons/mobile_recharge.png') }}" class="service-icon" />
							  </div>
						  </div> -->
							<div class="card-title d-flex align-items-center justify-content-center">
							  <i class="fas fa-mobile-alt fa-3x text-dark"></i>
						  </div>
						  <h3 class="card-title mb-2 service-text">Recharge</h3>
					  </a>
				  @endif
			  </div>		  </div>
	  </div>
	 
	  
	  {{-- <div class="col-lg-2 col-md-3 col-6 mb-4">
		  <div class="card gradient-dmtt fixed-card">
			  <div class="card-body">
				  @if ($customer->dmt == 1 && $customer->balance >0 && $customer->status ==="active" && $customer->pin >0 && $packageData['code'] !=0)
					  <a href="{{route('dmt.remitter-profile')}}">
						  <!-- <div class="card-title d-flex align-items-start justify-content-between">
							  <div class="card-img">
								  <img src="{{asset('assets/img/icons/money_transfer.png')}}" class="service-icon" />
							  </div>
						  </div> -->
						  <div class="card-title d-flex align-items-center justify-content-center">
							  <i class="fas fa-exchange-alt fa-3x text-dark"></i>
						  </div>
						  <h3 class="card-title mb-2 service-text">D M T </h3>
					  </a>
				  @else
					  <a href="javascript:void(0);" onclick="showAlert('{{ $customer->name }}',{{ $customer->balance }},{{$customer->pin}});">
						  <!-- <div class="card-title d-flex align-items-start justify-content-between">
							  <div class="card-img">
								  <img src="{{asset('assets/img/icons/money_transfer.png')}}" class="service-icon" />
							  </div>
						  </div> -->
						  <div class="card-title d-flex align-items-center justify-content-center">
							  <i class="fas fa-exchange-alt fa-3x  text-dark"></i>
						  </div>
						  <h3 class="card-title mb-2 service-text">D M T </h3>
					  </a>
				  @endif
			  </div>
		  </div>
	  </div> --}}

	   

	
	  
	  <!--Broadband-->
	  <div class="col-lg-2 col-md-3 col-6 b-4">
		  <div class="card  gradient-rechargee fixed-card">
			  <div class="card-body">
				  @if ($customer->bbps == 1  && $customer->balance >0 && $customer->status ==="active" && $customer->pin >0 && $packageData['code'] !=0)
					  <a href="{{route('getBroadbandISP')}}">
						  <!-- <div class="card-title d-flex align-items-start justify-content-between">
							  <div class="card-img">
								  <img src="{{ asset('assets/img/icons/mobile_recharge.png') }}" class="service-icon" />
							  </div>
						  </div> -->
							<div class="card-title d-flex align-items-center justify-content-center">
							  <i class="fas fa-wifi fa-3x text-dark"></i>
						  </div>
						  <h3 class="card-title mb-2 service-text">Recharge</h3>
					  </a>
				  @else
					  <a href="javascript:void(0);" onclick="showAlert('{{ $customer->name }}',{{ $customer->balance }},{{$customer->pin}});">
						  <!-- <div class="card-title d-flex align-items-start justify-content-between">
							  <div class="card-img">
								  <img src="{{ asset('assets/img/icons/mobile_recharge.png') }}" class="service-icon" />
							  </div>
						  </div> -->
							<div class="card-title d-flex align-items-center justify-content-center">
							  <i class="fas fa-wifi fa-3x text-dark"></i>
						  </div>
						  <h3 class="card-title mb-2 service-text">Broadband</h3>
					  </a>
				  @endif
			  </div>
		  </div>
	  </div>

	  


	  <!--Broadband Recharge -->
	  

	

		<!-- Insurance -->
		  <div class="col-lg-2 col-md-3 col-6 b-4">
		  <div class="card  gradient-rechargee fixed-card">
			  <div class="card-body">
				  @if ($customer->bbps == 1  && $customer->balance >0 && $customer->status ==="active" && $customer->pin >0 && $packageData['code'] !=0)
					  <a href="{{route('insuranceRecharge')}}">
						  <!-- <div class="card-title d-flex align-items-start justify-content-between">
							  <div class="card-img">
								  <img src="{{ asset('assets/img/icons/mobile_recharge.png') }}" class="service-icon" />
							  </div>
						  </div> -->
							<div class="card-title d-flex align-items-center justify-content-center">
							<i class="fas fa-shield-alt fa-3x text-dark"></i>
						  </div>
						  <h3 class="card-title mb-2 service-text">Insurance</h3>
					  </a>
				  @else
					  <a href="javascript:void(0);" onclick="showAlert('{{ $customer->name }}',{{ $customer->balance }},{{$customer->pin}});">
						  <!-- <div class="card-title d-flex align-items-start justify-content-between">
							  <div class="card-img">
								  <img src="{{ asset('assets/img/icons/mobile_recharge.png') }}" class="service-icon" />
							  </div>
						  </div> -->
							<div class="card-title d-flex align-items-center justify-content-center">
							<i class="fas fa-shield-alt fa-3x text-dark"></i>
						  </div>
						  <h3 class="card-title mb-2 service-text">Insurance</h3>
					  </a>
				  @endif
			  </div>
		  </div>
	  </div>
	

		<!-- Loan -->
		  <div class="col-lg-2 col-md-3 col-6 b-4">
		  <div class="card  gradient-rechargee fixed-card">
			  <div class="card-body">
				  @if ($customer->bbps == 1  && $customer->balance >0 && $customer->status ==="active" && $customer->pin >0 && $packageData['code'] !=0)
					  <a href="{{route('fastTagRecharge')}}">
						  <!-- <div class="card-title d-flex align-items-start justify-content-between">
							  <div class="card-img">
								  <img src="{{ asset('assets/img/icons/mobile_recharge.png') }}" class="service-icon" />
							  </div>
						  </div> -->
							<div class="card-title d-flex align-items-center justify-content-center">
							<i class="fa-solid fa-car fa-3x text-dark"></i>
						  </div>
						  <h3 class="card-title mb-2 service-text">FASTag</h3>
					  </a>
				  @else
					  <a href="javascript:void(0);" onclick="showAlert('{{ $customer->name }}',{{ $customer->balance }},{{$customer->pin}});">
						  <!-- <div class="card-title d-flex align-items-start justify-content-between">
							  <div class="card-img">
								  <img src="{{ asset('assets/img/icons/mobile_recharge.png') }}" class="service-icon" />
							  </div>
						  </div> -->
							<div class="card-title d-flex align-items-center justify-content-center">
							<i class="fa-solid fa-car fa-3x text-dark"></i>
						  </div>
						  <h3 class="card-title mb-2 service-text">FASTag</h3>
					  </a>
				  @endif
			  </div>
		  </div>
	  </div>
	

	


	
		<!-- Postpaid -->
		 <div class="col-lg-2 col-md-3 col-6 b-4">
		  <div class="card  gradient-rechargee fixed-card">
			  <div class="card-body">
				  @if ($customer->bbps == 1  && $customer->balance >0 && $customer->status ==="active" && $customer->pin >0 && $packageData['code'] !=0)
					  <a href="{{route('mobileBill')}}">
						  <!-- <div class="card-title d-flex align-items-start justify-content-between">
							  <div class="card-img">
								  <img src="{{ asset('assets/img/icons/mobile_recharge.png') }}" class="service-icon" />
							  </div>
						  </div> -->
							<div class="card-title d-flex align-items-center justify-content-center">
							<i class="fa-solid fa-mobile-button fa-3x text-dark"></i>
						  </div>
						  <h3 class="card-title mb-2 service-text">Postpaid</h3>
					  </a>
				  @else
					  <a href="javascript:void(0);" onclick="showAlert('{{ $customer->name }}',{{ $customer->balance }},{{$customer->pin}});">
						  <!-- <div class="card-title d-flex align-items-start justify-content-between">
							  <div class="card-img">
								  <img src="{{ asset('assets/img/icons/mobile_recharge.png') }}" class="service-icon" />
							  </div>
						  </div> -->
							<div class="card-title d-flex align-items-center justify-content-center">
							<i class="fa-solid fa-mobile-button fa-3x text-dark"></i>
						  </div>
						  <h3 class="card-title mb-2 service-text">Postpaid</h3>
					  </a>
				  @endif
			  </div>
		  </div>
	  </div>
		
	

		<!-- Credit Card -->
		
		 <div class="col-lg-2 col-md-3 col-6 b-4">
		  <div class="card  gradient-rechargee fixed-card">
			  <div class="card-body">
				  @if ($customer->bbps == 1  && $customer->balance >0 && $customer->status ==="active" && $customer->pin >0 && $packageData['code'] !=0)
					  <a href="{{route('creditCardRecharge')}}">
						  <!-- <div class="card-title d-flex align-items-start justify-content-between">
							  <div class="card-img">
								  <img src="{{ asset('assets/img/icons/mobile_recharge.png') }}" class="service-icon" />
							  </div>
						  </div> -->
							<div class="card-title d-flex align-items-center justify-content-center">
							<i class="fas fa-credit-card fa-3x text-dark"></i>
						  </div>
						  <h3 class="card-title mb-2 service-text">Credit Card</h3>
					  </a>
				  @else
					  <a href="javascript:void(0);" onclick="showAlert('{{ $customer->name }}',{{ $customer->balance }},{{$customer->pin}});">
						  <!-- <div class="card-title d-flex align-items-start justify-content-between">
							  <div class="card-img">
								  <img src="{{ asset('assets/img/icons/mobile_recharge.png') }}" class="service-icon" />
							  </div>
						  </div> -->
							<div class="card-title d-flex align-items-center justify-content-center">
							<i class="fas fa-credit-card fa-3x text-dark"></i>
						  </div>
						  <h3 class="card-title mb-2 service-text">Credit Card</h3>
					  </a>
				  @endif
			  </div>
		  </div>
	  </div>
		
		

		<!-- Electricity Bill -->
		 <div class="col-lg-2 col-md-3 col-6 b-4">
		  <div class="card  gradient-rechargee fixed-card">
			  <div class="card-body">
				  @if ($customer->bbps == 1  && $customer->balance >0 && $customer->status ==="active" && $customer->pin >0 && $packageData['code'] !=0)
					  <a href="{{route('electricityBill')}}">
						  <!-- <div class="card-title d-flex align-items-start justify-content-between">
							  <div class="card-img">
								  <img src="{{ asset('assets/img/icons/mobile_recharge.png') }}" class="service-icon" />
							  </div>
						  </div> -->
							<div class="card-title d-flex align-items-center justify-content-center">
							<i class="fas fa-bolt fa-3x  text-dark"></i>
						  </div>
						  <h3 class="card-title mb-2 service-text">Electricity</h3>
					  </a>
				  @else
					  <a href="javascript:void(0);" onclick="showAlert('{{ $customer->name }}',{{ $customer->balance }},{{$customer->pin}});">
						  <!-- <div class="card-title d-flex align-items-start justify-content-between">
							  <div class="card-img">
								  <img src="{{ asset('assets/img/icons/mobile_recharge.png') }}" class="service-icon" />
							  </div>
						  </div> -->
							<div class="card-title d-flex align-items-center justify-content-center">
							<i class="fas fa-bolt fa-3x  text-dark"></i>
						  </div>
						  <h3 class="card-title mb-2 service-text">Electricity</h3>
					  </a>
				  @endif
			  </div>
		  </div>
	  </div>
		
	
		

		<!-- Water Bill -->
		
		 <div class="col-lg-2 col-md-3 col-6 b-4">
		  <div class="card  gradient-rechargee fixed-card">
			  <div class="card-body">
				  @if ($customer->bbps == 1  && $customer->balance >0 && $customer->status ==="active" && $customer->pin >0 && $packageData['code'] !=0)
					  <a href="{{route('waterBill')}}">
						  <!-- <div class="card-title d-flex align-items-start justify-content-between">
							  <div class="card-img">
								  <img src="{{ asset('assets/img/icons/mobile_recharge.png') }}" class="service-icon" />
							  </div>
						  </div> -->
							<div class="card-title d-flex align-items-center justify-content-center">
							<i class="fas fa-tint fa-3x text-dark"></i>
						  </div>
						  <h3 class="card-title mb-2 service-text">Water</h3>
					  </a>
				  @else
					  <a href="javascript:void(0);" onclick="showAlert('{{ $customer->name }}',{{ $customer->balance }},{{$customer->pin}});">
						  <!-- <div class="card-title d-flex align-items-start justify-content-between">
							  <div class="card-img">
								  <img src="{{ asset('assets/img/icons/mobile_recharge.png') }}" class="service-icon" />
							  </div>
						  </div> -->
							<div class="card-title d-flex align-items-center justify-content-center">
							<i class="fas fa-tint fa-3x text-dark"></i>
						  </div>
						  <h3 class="card-title mb-2 service-text">Water</h3>
					  </a>
				  @endif
			  </div>
		  </div>
	  </div>
	
	<!-- Landline -->
<div class="col-lg-2 col-md-3 col-6 mb-4">
  <div class="card gradient-rechargee fixed-card">
    <div class="card-body">
      @if ($customer->bbps == 1 && $customer->balance > 0 && $customer->status === "active" && $customer->pin > 0 && $packageData['code'] !=0)
        <a href="{{ route('landlineBill') }}">
          <div class="card-title d-flex align-items-center justify-content-center">
            <i class="fas fa-phone fa-3x text-dark"></i>
          </div>
          <h3 class="card-title mb-2 service-text">Landline</h3>
        </a>
      @else
        <a href="javascript:void(0);" onclick="showAlert('{{ $customer->name }}', {{ $customer->balance }}, {{ $customer->pin }});">
          <div class="card-title d-flex align-items-center justify-content-center">
            <i class="fas fa-phone fa-3x text-dark"></i>
          </div>
          <h3 class="card-title mb-2 service-text">Landline</h3>
        </a>
      @endif
    </div>
  </div>
</div>

<!-- DTH -->
<div class="col-lg-2 col-md-3 col-6 mb-4">
  <div class="card gradient-rechargee fixed-card">
    <div class="card-body">
      @if ($customer->bbps == 1 && $customer->balance > 0 && $customer->status === "active" && $customer->pin > 0 && $packageData['code'] !=0)
        <a href="{{ route('dthRecharge') }}">
          <div class="card-title d-flex align-items-center justify-content-center">
            <i class="fas fa-satellite-dish fa-3x text-dark"></i>
          </div>
          <h3 class="card-title mb-2 service-text">DTH</h3>
        </a>
      @else
        <a href="javascript:void(0);" onclick="showAlert('{{ $customer->name }}', {{ $customer->balance }}, {{ $customer->pin }});">
          <div class="card-title d-flex align-items-center justify-content-center">
            <i class="fas fa-satellite-dish fa-3x text-dark"></i>
          </div>
          <h3 class="card-title mb-2 service-text">DTH</h3>
        </a>
      @endif
    </div>
  </div>
</div>

<!-- Gas Bill -->
<div class="col-lg-2 col-md-3 col-6 mb-4">
  <div class="card gradient-rechargee fixed-card">
    <div class="card-body">
      @if ($customer->bbps == 1 && $customer->balance > 0 && $customer->status === "active" && $customer->pin > 0 && $packageData['code'] !=0)
        <a href="{{ route('gasRecharge') }}">
          <div class="card-title d-flex align-items-center justify-content-center">
            <i class="fa-solid fa-bottle-droplet fa-3x text-dark"></i>
          </div>
          <h3 class="card-title mb-2 service-text">Gas Bill</h3>
        </a>
      @else
        <a href="javascript:void(0);" onclick="showAlert('{{ $customer->name }}', {{ $customer->balance }}, {{ $customer->pin }});">
          <div class="card-title d-flex align-items-center justify-content-center">
            <i class="fa-solid fa-bottle-droplet fa-3x text-dark"></i>
          </div>
          <h3 class="card-title mb-2 service-text">Gas Bill</h3>
        </a>
      @endif
    </div>
  </div>
</div>
<!---->
{{-- <div class="col-lg-2 col-md-3 col-6 mb-4">
  <div class="card gradient-rechargee fixed-card">
    <div class="card-body">
		 @if ($customer->cms == 1 && $customer->balance >0 && $customer->status ==="active" && $customer->pin >0 && $packageData['code'] !=0)
        <a href="{{ route('cms.admin.transactions') }}">
          <div class="card-title d-flex align-items-center justify-content-center">
            <i class="fas fa-file-invoice fa-3x text-dark"></i>  <!-- CMS Icon -->
          </div>
          <h3 class="card-title mb-2 service-text">CMS</h3>
        </a>
      @else
        <a href="javascript:void(0);" onclick="showAlert('{{ $customer->name }}', {{ $customer->balance }}, {{ $customer->pin }});">
          <div class="card-title d-flex align-items-center justify-content-center">
            <i class="fas fa-file-invoice fa-3x text-dark"></i>
          </div>
          <h3 class="card-title mb-2 service-text">CMS</h3>
        </a>
      @endif
    </div>
  </div>
</div> --}}

{{-- PPI   --}}

{{-- <div class="col-lg-2 col-md-3 col-6 mb-4">
		  <div class="card gradient-aepss fixed-card">
			  <div class="card-body">
				  @if ($customer->aeps == 1 && $customer->status ==="active" && $customer->pin !=0 && $packageData['code'] !=0)
					  <a href="{{ route('agent.register') }}">
						  <!-- <div class="card-title d-flex align-items-start justify-content-between">
							  <div class="card-img">
								  <img src="{{ asset('assets/img/icons/AEPS.png') }}" class="service-icon" />
							  </div>
						  </div> -->
						  <div class="card-title d-flex align-items-center justify-content-center">
                           <i class="fas fa-wallet fa-3x text-success"></i>
							  </div>
						  <h3 class="card-title mb-2 service-text">PPI</h3>
					  </a>
				  @else
					  <a href="javascript:void(0);" onclick="showAlert('{{ $customer->name }}',1,{{$customer->pin}});">
						  <!-- <div class="card-title d-flex align-items-start justify-content-between">
							  <div class="card-img">
								  <img src="{{ asset('assets/img/icons/AEPS.png') }}" class="service-icon" />
							  </div>
						  </div> -->
						  <div class="card-title d-flex align-items-center justify-content-center">
							  <i class="fas fa-fingerprint fa-3x text-dark"></i>
						  </div>
						  <h3 class="card-title mb-2 service-text">PPI</h3>
					  </a>
				  @endif
			  </div>
		  </div>
 </div> --}}
{{-- payout --}}


{{-- <div class="col-lg-2 col-md-3 col-6 mb-4">
  <div class="card gradient-rechargee fixed-card">
    <div class="card-body">
		 @if ($customer->payout == 1 && $customer->balance >0 && $customer->status ==="active" && $customer->pin >0 && $packageData['code'] !=0)
        <a href="{{route('usercg.verifyForm')}}">
          <div class="card-title d-flex align-items-center justify-content-center">
            <i class="fas fa-money-check-alt fa-3x text-dark"></i>  <!-- CMS Icon -->
          </div>
          <h3 class="card-title mb-2 service-text">Quick Transfer</h3>
        </a>
      @else
        <a href="javascript:void(0);" onclick="showAlert('{{ $customer->name }}', {{ $customer->balance }}, {{ $customer->pin }});">
          <div class="card-title d-flex align-items-center justify-content-center">
            <i class="fas fa-money-check-alt fa-3x text-dark"></i>
          </div>
          <h3 class="card-title mb-2 service-text">Quick Transfer</h3>
        </a>
      @endif
    </div>
  </div>
</div> --}}

<div class="col-lg-2 col-md-3 col-6 mb-4">
  <div class="card gradient-rechargee fixed-card">
    <div class="card-body">
				  @if ($customer->cc_link == 1 && $customer->balance >0 && $customer->status ==="active" && $customer->pin >0 && $packageData['code'] !=0)
        <a href="{{ route('leads.index') }}">
          <div class="card-title d-flex align-items-center justify-content-center">
            <i class="fas fa-credit-card fa-3x text-dark"></i> <!-- CC Apply Icon -->
          </div>
          <h3 class="card-title mb-2 service-text">CC Apply</h3>
        </a>
      @else
        <a href="javascript:void(0);" onclick="showAlert('{{ $customer->name }}', {{ $customer->balance }}, {{ $customer->pin }});">
          <div class="card-title d-flex align-items-center justify-content-center">
            <i class="fas fa-credit-card fa-3x text-dark"></i>
          </div>
          <h3 class="card-title mb-2 service-text">CC Apply</h3>
        </a>
      @endif
    </div>
  </div>
</div>
{{-- <div class="col-lg-2 col-md-3 col-6 mb-4">
  <div class="card gradient-rechargee fixed-card">
    <div class="card-body">
      @if ($customer->aeps_stm == 1 && $customer->balance > 0 && $customer->status === "active" && $customer->pin > 0 && $packageData['code'] !=0)
        <a href="{{ route('aeps.settlement') }}">
          <div class="card-title d-flex align-items-center justify-content-center">
            <i class="fas fa-university fa-3x text-success"></i> <!-- AePS Settlement Icon -->
          </div>
          <h3 class="card-title mb-2 service-text">AePS Settlement</h3>
        </a>
      @else
        <a href="javascript:void(0);" onclick="showAlert('{{ $customer->name }}', {{ $customer->balance }}, {{ $customer->pin }});">
          <div class="card-title d-flex align-items-center justify-content-center">
            <i class="fas fa-university fa-3x text-muted"></i>
          </div>
          <h3 class="card-title mb-2 service-text">AePS Settlement</h3>
        </a>
      @endif
    </div>
  </div>
</div> --}}

<!-- Loan Services -->
<div class="col-lg-2 col-md-3 col-6 mb-4">
  <div class="card gradient-gass fixed-card">
    <div class="card-body">
      <a href="{{ route('loan.details') }}">
        <div class="card-title d-flex align-items-center justify-content-center">
          <i class="fa-solid fa-hand-holding-usd fa-3x gradient-icon"></i>
        </div>
        <h3 class="card-title mb-2 mt-2 service-text">Loan Services</h3>
      </a>
    </div>
  </div>
</div>
<!-- Loan Services -->
<!--<div class="col-lg-2 col-md-3 col-6 mb-4">-->
<!--  <div class="card gradient-gass fixed-card">-->
<!--    <div class="card-body">-->
<!--      <a href="{{ route('upi.form') }}">-->
<!--        <div class="card-title d-flex align-items-center justify-content-center">-->
<!--          <i class="fa-solid fa-wallet fa-3x gradient-icon"></i>-->
<!--        </div>-->
<!--        <h3 class="card-title mb-2 mt-2 service-text">Quick payment</h3>-->
<!--      </a>-->
<!--    </div>-->
<!--  </div>-->
<!--</div>-->
	  
  
  <div class="col-lg-2 col-md-3 col-6 mb-4">
  <div class="card gradient-rechargee fixed-card">
    <div class="card-body">
		 @if ($customer->payout == 1 && $customer->balance >0 && $customer->status ==="active")
        <a href="{{ route('upi.form') }}">
          <div class="card-title d-flex align-items-center justify-content-center">
            <i class="fa-solid fa-wallet fa-3x gradient-icon"></i> <!-- CMS Icon -->
          </div>
          <h3 class="card-title mb-2 service-text">Quick payment</h3>
        </a>
      @else
        <a href="javascript:void(0);" onclick="showAlert('{{ $customer->name }}', {{ $customer->balance }}, {{ $customer->pin }});">
          <div class="card-title d-flex align-items-center justify-content-center">
             <i class="fa-solid fa-wallet fa-3x gradient-icon"></i>
          </div>
          <h3 class="card-title mb-2 service-text">Quick payment</h3>
        </a>
      @endif
    </div>
  </div>
</div>
	  @foreach($services as $service)
		  <div class="col-lg-2 col-md-3 col-6 mb-4">
			  <div class="card dynamic-service-card">
				  <div class="card-body">
					  <a href="{{ $service->service_link }}" target="_blank">
						  <div class="card-title d-flex align-items-start justify-content-center">
							  <div class="card-img">
								  <img src="{{ $service->logo_name }}" class="service-icon" />
							  </div>
						  </div>
						  <h3 class="card-title mb-2 service-text">{{ $service->service }}</h3>
					  </a>
				  </div>
			  </div>
		  </div>
	  @endforeach
	  
		   @foreach($services as $service)
		  <div class="col-lg-2 col-md-3 col-6 b-4">
			  <div class="card">
				  <div class="card-body">
					  <a href="{{ $service->service_link }}" target="_blank">
						  <div class="card-title d-flex align-items-start justify-content-between">
							  <div class="card-img">
								  <img src="{{ $service->logo_name }}" class="service-icon" />
							  </div>
						  </div>
						  <h3 class="card-title mb-2 service-text">{{ $service->service }}</h3>
					  </a>
				  </div>
			  </div>
		  </div>
		  @endforeach 
	 
	 
	
  </div> 

</div>


 







<!-- Carousel (Visible Only on Mobile) -->
<div id="mobileCarousel" class="carousel slide d-md-none mb-5 mt-2 rounded" data-bs-ride="carousel" style="max-width: 95%; margin: auto;">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="{{asset('assets/img/carousel_5.jpg')}}" class="d-block w-100 rounded-3" alt="Slide 1" style="height: 160px; object-fit: cover;">
        </div>
        <div class="carousel-item">
            <img src="{{asset('assets/img/carousel_2.jpg')}}" class="d-block w-100 rounded-3" alt="Slide 2" style="height: 160px; object-fit: cover;">
        </div>
        <div class="carousel-item">
            <img src="{{asset('assets/img/carousel_3.jpg')}}" class="d-block w-100 rounded-3" alt="Slide 3" style="height: 160px; object-fit: cover;">
        </div>
    </div>
    <a class="carousel-control-prev" href="#mobileCarousel" role="button" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    </a>
    <a class="carousel-control-next" href="#mobileCarousel" role="button" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
    </a>
</div>


			

 


@endif
<!-- KYC Modal -->
@if ($customer->fkyc !== 1)
<div class="modal fade" id="kycModal" tabindex="-1" aria-labelledby="kycModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="kycModalLabel">KYC Required</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Please complete your KYC to continue using our services.</p>
                 <!-- Address (As per Aadhar) -->
                 <form action="{{route('admin.client.storekyc')}}" method="post" enctype="multipart/form-data">
                    @csrf
            <div class="mb-3">
                <label for="address" class="form-label">Address (As per Aadhar)</label>
                <input type="text" class="form-control" id="address" name="address" placeholder="Full Address" required>
                <div class="row mt-2">
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="city" placeholder="City" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="state" placeholder="State" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="pincode" placeholder="PIN Code" required>
                    </div>
                </div>
            </div>
            

            <!-- Aadhar Number & Upload -->
            <div class="mb-3">
				@if (session('role')=='Retailer')
                <label for="aadhar" class="form-label">Aadhar No</label>
                <input type="text" class="form-control" id="aadhar" name="aadhar" placeholder="Enter Aadhar No" maxlength="12" required>
				@endif
                <label class="form-label mt-2">Upload Aadhar Front & Back</label>
                <input type="file" class="form-control mb-2" name="aadhar_front" accept="image/*" required>
                <input type="file" class="form-control" name="aadhar_back" accept="image/*" required>
            </div>

            <!-- PAN Number & Upload -->
            <div class="mb-3">
				@if (session('role')=='Retailer')
               <label for="pan" class="form-label">PAN No</label>
				<input type="text" 
					class="form-control text-uppercase" 
					id="pan" 
					name="pan" 
					placeholder="Enter PAN No" 
					maxlength="10" 
					oninput="this.value = this.value.toUpperCase()" 
					pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}" 
					title="Enter a valid PAN format: 5 letters, 4 digits, 1 letter" 
					required>

				@endif
                <label class="form-label mt-2">Upload PAN Image</label>
                <input type="file" class="form-control" name="pan_image" accept="image/*" required>
            </div>

            <!-- Bank Details -->
            <div class="mb-3">
                <label for="account_no" class="form-label">Bank Account Details</label>
                <input type="text" class="form-control mb-2" name="account_no" placeholder="Account Number" required>
                <input type="text" class="form-control mb-2" name="ifsc" placeholder="IFSC Code" required>
                <input type="text" class="form-control mb-2" name="bank_name" placeholder="Bank Name" required>
                <label class="form-label mt-2">Upload Passbook / Cheque / Bank Statement</label>
                <input type="file" class="form-control" name="bank_image" accept="image/*" required>
            </div>

				<!-- Inside the modal-body, before the Submit button -->
<div class="mb-3">
    <label class="form-label">Upload Selfie</label>
    <div class="text-center mb-2">
        <video id="video" autoplay style="display:none; width:100%; border-radius:8px;"></video>
        <img id="preview"  style="display:none; width:100%; border-radius:8px;" alt="Selfie Preview">
    </div>
    <div class="text-center">
        <button type="button" class="btn btn-primary btn-sm" onclick="openCamera()">📷 Take Selfie</button>
        <label class="btn btn-success btn-sm mb-0">
            📁 Choose from Gallery
            <input type="file" accept="image/*" onchange="previewImage(event)" style="display:none;">
        </label>
    </div>
    <input type="hidden" name="selfie_data" id="selfie_data">
</div>

            <button class="btn btn-success">Submit Kyc Data</button>
        </form>
            </div>
        </div>
    </div>
</div>
@endif
         <style>

.custom-carousel-height {
    height: 200px;
}

.custom-carousel-height .carousel-item img {
    height: 100%;
    object-fit: cover; /* This makes sure the image scales and covers the entire height */
}

</style>
<script>
	let stream;
	
	function openCamera() {
		navigator.mediaDevices.getUserMedia({ video: true })
			.then(s => {
				stream = s;
				const video = document.getElementById("video");
				const preview = document.getElementById("preview");
				video.srcObject = stream;
				video.style.display = "block";
				preview.style.display = "none";
	
				// Wait 3 seconds and capture
				setTimeout(() => {
					capturePhoto();
				}, 3000);
			})
			.catch(err => alert("Camera access denied: " + err));
	}
	
	function capturePhoto() {
		const video = document.getElementById("video");
		const preview = document.getElementById("preview");
	
		const canvas = document.createElement("canvas");
		canvas.width = video.videoWidth;
		canvas.height = video.videoHeight;
		canvas.getContext("2d").drawImage(video, 0, 0);
	
		const imageData = canvas.toDataURL("image/png");
		preview.src = imageData;
		preview.style.display = "block";
		video.style.display = "none"; 
	
		// Store image in hidden input
		document.getElementById("selfie_data").value = imageData;
	
		if (stream) {
			stream.getTracks().forEach(track => track.stop());
		}
	}
	
	function previewImage(event) {
		const reader = new FileReader();
		reader.onload = function () {
			const preview = document.getElementById("preview");
			document.getElementById("selfie_data").value = reader.result;
			preview.src = reader.result;
			preview.style.display = "block";
			document.getElementById("video").style.display = "none";
		}
		reader.readAsDataURL(event.target.files[0]);
	}
	</script>
	
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var status = {{ $customer->pin }}; // Default to 1 if not set
        if (status ==0) {
            $('#kycModal').modal('show'); // Show modal if pin == 0
        }
    });
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>




{{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"> --}}

{{-- <!-- Bottom Navigation Bar -->
<nav class="navbar fixed-bottom navbar-light bg-white border-top d-md-none">
    <div class="container d-flex justify-content-around">
        <a href="#" class="text-gray text-center">
            <i class="fa-solid fa-house fs-4"></i>
            <div class="small">Home</div>
        </a>
        <a href="#" class="text-gray text-center">
            <i class="fa-solid fa-th fs-4"></i>
            <div class="small">Services</div>
        </a>
        <a href="#" class="text-gray text-center">
            <i class="fa-solid fa-wallet fs-4"></i>
            <div class="small">Wallet</div>
        </a>
        <a href="#" class="text-gray text-center">
            <i class="fa-solid fa-user-circle fs-4"></i>
            <div class="small">Profile</div>
        </a>
    </div>
</nav> --}}

@endsection
