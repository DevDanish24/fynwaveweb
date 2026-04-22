<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Fynwave OTP Verification</title>
	<style>
		@import url('https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700&display=swap');
		body {
			font-family: 'Manrope', sans-serif;
			background-color: #ffffff;
			margin: 0;
			padding: 0;
		}
		.container {
			max-width: 600px;
			margin: 20px auto;
			border: 1px solid #F0F0F0;
			padding: 20px;
			box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
			border-radius: 10px;
		}
		.header, .footer {
			text-align: center;
			padding: 15px 0;
			background-color: #4CAF50;
			color: white;
			font-size: 20px;
			font-weight: 700;
			border-radius: 10px 10px 0 0;
		}
		.footer {
			font-size: 14px;
			border-radius: 0 0 10px 10px;
		}
		.content {
			padding: 20px;
			text-align: center;
		}
		.user-info {
			background-color: #F9F9F9;
			padding: 15px;
			border-radius: 8px;
			margin: 15px 0;
		}
		.info-item {
			font-size: 16px;
			font-weight: 500;
			margin: 5px 0;
		}
		.highlight {
			color: #6094cf;
			font-weight: 700;
		}
		.note {
			font-size: 14px;
			color: #FF0000;
			font-weight: 600;
			margin-top: 15px;
		}
		@media screen and (max-width: 600px) {
			.container {
				width: 90%;
				padding: 15px;
			}
		}
	</style>
</head>
<body>
	<div class="container">
		<div class="header">Fynwave OTP Verification</div>
		<div class="content">
			<p>Dear <b class="highlight">{{ $name }}</b>,</p>
			<p>We have received a request to verify your account. Please use the following OTP:</p>
			
			<div class="user-info">
				<p class="info-item">
					Your One Time Password (OTP) is: <br>
					<b class="highlight" style="font-size:22px;">{{ $otp }}</b>
				</p>
				<p class="info-item">This OTP is valid for <b class="highlight">10 minutes</b>.</p>
			</div>
			
			<p>Please do not share this OTP with anyone for security reasons.</p>
			<p class="note">If you did not request this OTP, please contact our support team immediately.</p>
		</div>
		<div class="footer">Thanks, Fynwave Team</div>
	</div>
</body>
</html>
