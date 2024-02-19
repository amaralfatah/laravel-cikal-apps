<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>LPJ - {{ $query->added_by. '- '. $query->units_name }}</title>
	<style type="text/css">
		* {
			padding: 5px;
			font-family: "Francisco Display Pro", sans-serif;
		}
		h2{
			font-family: Arial Rounded MT Bodoni;
			color: rgb(24, 24, 132);
		}

		h5{
			margin-top: 8px;
			margin-bottom: 8px;
		}

		img{
			width: 50px;
			height: 50px;
		}

		.img {
			width: 0%;
			margin-top: -80px;
			margin-left: 81%;
			-webkit-align-items: center;
			align-items: center;
		}

		.kotak-cek{
			border-radius: 10px;
			padding: 0px;
			margin-top: 23px;
			border:1px solid #ddd ;
		}

		.kotak{
			margin-left: 60%;
			margin-top: -30px;
			margin-bottom: 10px;
			display: flex;
			gap: 1rem;
		}
		.satu,
		.dua {
			width: 50%;
			display: flex;
			flex-direction: column;
		}

		label {
			font-size: 9pt;
			display: flex;
			gap: 1rem;
			height: 16px;
		}
		.kotak2 {
			display: flex;
			gap: 0rem;
			height: 40px;
		}

		.kotak3>.kotak-cek{
			height: 550px; margin-bottom:20px; width:  100%;border: 1px solid #ddd;
		}

		table {
			margin-top: 0px;
			border-collapse: collapse;
			width: 100%;
		}
		.form-control {
			display: flex;
		}

		th,
		td {
			/* tambah */
			border: 1px solid #ddd;
			padding:12px;
			font-size: 9pt;
			text-align: left;
		}

		tr:nth-child(odd) {
			background-color: #eee; /* Ubah warna sesuai keinginan Anda */
		}


		th {
			background-color: #ddd;
			font-weight: bold;
		}

		tfoot {
			font-weight: bold;
			font-size: 14px;
		}

		.title {
			max-width: 80%;
			margin: -1%;
			margin-bottom: 3%;
			background-color: #ddd;
			padding: 0px;
			display: flex;
			justify-content: center;
		}

		.note {
			max-width: 100%;
			border: 1px solid #ddd;
			padding: 10px;
			height: 40px;
			display: flex;
			justify-content: start;
		}

		.footer{
			display: flex;
			justify-content: space-between;
			margin-top: 0%;
		}


		#folderName {
			display: none;
		}

		@media print {


			body {
				padding: 0px;
				font-size: 9pt;
				-webkit-print-color-adjust: exact;
				print-color-adjust: exact;
			}



			.satu,
			.dua {
				margin: -1%;
			}
			label{
				font-size: 8pt;
			}

			th,
			td {
				font-size: 7pt;
			}
			th, td,table,.kotak-cek,.kotak,.kotak2{
				page-break-inside: avoid;
			}

			div.kotak2.ktk{
				margin-top: 30%;
				padding: 100%;
			}
			.kotak2{
				margin-top: -23px;
				height: 46px;
			}

			.kotak-cek{
				padding: 0px;
				margin-top: 15px;
				/* tambah */
				border:1px solid #ddd ;
			}

			.footer {
				font-size: 6pt;
				margin-top: -3%;
			}

			.h6{
				margin-top: 0% !important;
			}
			.footer>.kotak-cek>p{
				text-align: center;
				padding: -40px !important;
				margin-top: -40%;
				margin-left: -5% !important;
				margin-bottom: 0% !important;

			}
			div.kotak3>.kotak-cek{
				height: 370px;
			}
			.cek2>.kotak2>.kotak-cek{
				width: 40%;
				height: 40px;
			}
			div.cek3{
				display: flex;
				gap: 6rem;
				white-space: nowrap;
			}
			img{
				width: 40px;
				height: 40px;
			}

			.img
			{
				margin-top: -75px;
			}
			div.tiga{
				margin-left: -40%;
			}
			.kotak3{
				margin-top: -3%;
			}

			.footer>.foot>.additional-info{
				margin-top: -8px !important;
			}

		}

	</style>
</head>
<body>
<div class="header">
	<div class="title-container" style="margin-bottom: -27px;">
		<div class="title">
			<h5><span>LAPORAN PERTANGGUNGJAWABAN</span></h5>
		</div>
		<div class="img" style="display: flex; align-items: center;">
			<img src="{{ asset('default.png') }}" alt="">
			<h2>CIKAL</h2>
		</div>
	</div>
	<div class="additional-info" style="display: flex;margin: -1%">
		<div class="satu">
			<label for="">NO. ADVANCE : {{ $query->budget_no }}</label>
			<label for="">NAMA : {{ $query->added_by }}</label>

			<table>
				<thead>
				<tr>
					<th>Lokasi</th>
					<th>Tgl. Penerimaan
					</th>
				</tr>
				</thead>
				<tbody>
				<tr>
					<td>{{$query->units_name }}</td>
					<td> {{ collect( $query->transactions)->pluck('settlement_date')->join('') }}</td>
				</tr>
				</tbody>
			</table>

		</div>

		<div class="dua" style="margin-left: 150px;
          margin-top: 26px;">
			<label for=""
			>TANGGAL : {{ format_datetime($query->budget_date_at) }}
				<p></p
				></label>

			<table>
				<thead>
				<tr>
					@php
						$status = collect($query->transactions)->pluck('payment_status')->unique();
							  if (collect($status)->contains('paid') && !blank($query->attachments??[])){
								  $statusAccountability = 'Open';
							  }
                              else {
                                  $statusAccountability = 'Close';
                              }
					@endphp
					<th>Status</th>
					<th>Total Penerimaan
					</th>
				</tr>
				</thead>

				<tbody>
				<tr>
					<td>{{ $statusAccountability }}</td>
					<td> {{ format_currency(collect($query->transactionPayments)->pluck('amount')->join('') ?? 0) }}</td>
				</tr>
				</tbody>
			</table>

		</div>
	</div>
</div>

<table>
	<thead>
	<tr>
		<th colspan="6" style="align-items: center; text-align: center;
          vertical-align: middle; padding: 8px; border: 1px solid #b6b3b3;">Detail
		</th>
	</tr>
	<tr>
		<th>BUSINESS UNIT</th>
		<th>DESCRIPTION</th>
		<th>UNIT</th>
		<th>Advance</th>
		<th>Actual</th>
		<th>Difference</th>
	</tr>
	</thead>
	<tbody>
	@foreach($query->budgetRequestDetails as $budgetDetail)
		<tr>
		<td>{{ $query->units_name }}</td>
			<td> {{ $budgetDetail->note }}</td>
			<td> {{ $budgetDetail->quantity }} </td>
			<td>{{ format_currency($budgetDetail->amount * $budgetDetail->quantity) }}</td>
			<td>{{ format_currency(collect($query->transactions)->pluck('final_total')->join('')) }}</td>
			<td>{{ format_currency( (collect($query->transactions)->pluck('final_total')->join('') - collect($query->transactions)->pluck('actual_br')->join('')) ?? 0 ) }}</td>
	</tr>
	@endforeach
	</tbody>
	<tfoot>
	<tr>
		<td colspan="1"></td>
		<td colspan="2" style="text-align: right">TOTAL:</td>
		@php
			$amounts = collect($query->budgetRequestDetails)->pluck('amount');
			$quantities = collect($query->budgetRequestDetails)->pluck('quantity');

			$totalAmount = $amounts->sum();
			$totalQuantity = $quantities->sum();
			$result = $totalAmount * $totalQuantity;
		@endphp
		<td>{{ $totalAmount }}</td>
		<td>{{ format_currency(collect($query->transactions)->pluck('actual_br')->sum()) }}</td>
		<td>{{ format_currency( (collect($query->transactions)->pluck('final_total')->sum() - collect($query->transactions)->pluck('actual_br')->sum())) }}</td>
	</tr>
	</tfoot>
</table>
<div class="total"></div>

<div class="kotak">
	<div
			id="total_pembayaran"
			class="kotak-cek" style="margin-bottom: -10px;
        margin-top: 20px;
        padding: 6px;
        text-align: -webkit-center; background-color: #ddd; width: 100%;"
			style="height: 50%; width: 50%"
			readonly
	>
		Anggaran Sesuai/Kurang/Lebih
	</div>
	<br />
</div>

<div class="kotak3">
	<div
			class="kotak-cek"
	>
		<div class="additional-info" style="display: flex">
			<div class="satu" style="width: 100%">
				<label for="">MANDATORY CHECKLIST DOCUMENTS: </label>

				<div class="kotak2">
					<div
							class="kotak-cek"
							style="height: 25px; width: 25px"
					></div>
					<h6>Copy approved Permintaan Anggaran dari advance ybs</h6>
				</div>
				<div class="kotak2">
					<div
							class="kotak-cek"
							style="height: 25px; width: 25px"
					></div>
					<h6>Supporting document (ASLI), pilih satu/lebih</h6>
				</div>

				<div class="cek2" style="margin-left: 40px">
					<div class="kotak2">
						<div
								class="kotak-cek"
								style="height: 25px; width: 25px"
						></div>
						<h6>Invoice dari vendor, hotels, dll</h6>
					</div>
					<div class="kotak2">
						<div
								class="kotak-cek"
								style="height: 25px; width: 25px"
						></div>
						<h6>Faktur pajak, jika ada PPN</h6>
					</div>
					<div class="kotak2">
						<div
								class="kotak-cek"
								style="height: 25px; width: 25px"
						></div>
						<h6>Bills/Kwitansi, misal: pembelian barang, makan, dll</h6>
					</div>
					<div class="kotak2">
						<div
								class="kotak-cek"
								style="height: 25px; width: 25px"
						></div>
						<h6>Ticket, misal: pesawat, kereta</h6>
					</div>
				</div>

				<div class="cek3" style="display:flex; gap: 4rem">
					<div class="sejajar2">
						<div class="kotak2">
							<div
									class="kotak-cek"
									style="height: 25px; width: 25px"
							></div>
							<h6>Ada Sisa Lebih Advance ?:</h6>
						</div>

						<div class="cek2" style="margin-left: 40px">
							<div class="kotak2">
								<div
										class="kotak-cek"
										style="height: 25px; width: 25px"
								></div>
								<h6>Bukti bank transfer ke HO</h6>
							</div>
							<div class="kotak2">
								<div
										class="kotak-cek"
										style="height: 25px; width: 25px"
								></div>
								<h6>Petty Cash In receipt</h6>
							</div>
						</div>
					</div>

					<div class="sejajar2">
						<div class="kotak2">
							<div
									class="kotak-cek"
									style="height: 25px; width: 25px"
							></div>
							<h6>Ada Sisa Lebih Advance ?:</h6>
						</div>

						<div class="cek2" style="margin-left: 40px">
							<div class="kotak2">
								<div
										class="kotak-cek"
										style="height: 25px; width: 25px"
								></div>
								<h6>Bukti bank transfer ke HO</h6>
							</div>
							<div class="kotak2">
								<div
										class="kotak-cek"
										style="height: 25px; width: 25px"
								></div>
								<h6>Petty Cash In receipt</h6>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="tiga">
				<div class="mb-3">
					<div
							class="kotak-cek" style="padding: 40px;"
							id="exampleFormControlTextarea1"
							rows="3"
					><p style="margin-left: -38px;
              margin-top: -38px ">Note:</p></div>

					<h6>
						** Jika nominal transaksi < 1,000,000,- disarankan melalui Kasir
					</h6>
				</div>
			</div>
		</div>
	</div>
</div>



<div class="footer">
	<div
			class="kotak-cek" style="padding: 40px;width: 19%;"
			id="exampleFormControlTextarea1"
			rows="3"
	><p style="margin-left: 44px;
    margin-top: -17px  ">Diajukan oleh:</p>
		<p style="margin-bottom: -9%;
    margin-top: 15%;">
			( {{ $query->added_by }} )
		</p>
	</div>

	<div
			class="kotak-cek" style="padding: 40px;width: 19%;"
			id="exampleFormControlTextarea1"
			rows="3"
	><p style="margin-left: 44px;
    margin-top: -17px  ">Disetujui oleh:</p>
		<p style="margin-bottom: -9%;
    margin-top: 15%;margin-left: 18%;">
			(Budget Owner)
		</p>
	</div>

	<div
			class="kotak-cek" style="padding: 40px;width: 19%;"
			id="exampleFormControlTextarea1"
			rows="3"
	><p style="margin-left: 44px;
    margin-top: -17px  ">Diterima oleh:</p>
		<p style="margin-bottom: -9%;
    margin-top: 15%;margin-left: 18%;">
			(FTA / Kasir)
		</p>
	</div>

</div>
<h6 class="h6" style="display: flex; justify-content: space-between;margin-top: 0%;">***Disarankan untuk men-scan semua dokumen dan supporting nya dalam satu file sebelum disubmit ke FTA
	<label for="" style="font-size: 10px;">Update:<p></p></label> </h6>

<script>
        window.onload = function() {
            window.print();
        };
	</script>
</body>

</html>