<?php include 'headerin.php';
require_once 'inc_chef_auditor.php';
chef_auditor_ensure_master_table($conn);
chef_auditor_ensure_requests_table($conn);

$master = null;
$mq = $conn->query('SELECT * FROM tbl_chef_auditor_master WHERE id = 1 LIMIT 1');
if ($mq && $mq->num_rows) {
	$master = $mq->fetch_assoc();
}
$chefOn = $master && (int) $master['chef_status'] === 1;
$audOn = $master && (int) $master['auditor_status'] === 1;
$myPhone = isset($row['Phone']) ? preg_replace('/\D/', '', (string) $row['Phone']) : '';
?>
<style>
.maha-hero-ca {
	background: linear-gradient(135deg, var(--finwallapp-theme-color-grad-3) 0%, var(--finwallapp-theme-color) 55%, var(--finwallapp-theme-color-grad-1) 100%);
	color: #fff;
	border-radius: var(--finwallapp-rounded);
	padding: 1.25rem 1rem;
	margin-bottom: 1rem;
	box-shadow: 0 12px 28px rgba(13, 148, 136, 0.22);
}
.maha-hero-ca h1 { font-size: 1.15rem; font-weight: 700; margin: 0 0 0.35rem 0; }
.maha-hero-ca p { margin: 0; opacity: 0.92; font-size: 0.85rem; }
.ca-card {
	border: none;
	border-radius: var(--finwallapp-rounded);
	box-shadow: 0 4px 18px rgba(0,0,0,0.06);
	overflow: hidden;
}
.ca-pill {
	display: inline-block;
	padding: 0.2rem 0.55rem;
	border-radius: 999px;
	font-size: 0.7rem;
	font-weight: 600;
	background: rgba(255,255,255,0.2);
}
#ca_calc_box { min-height: 5rem; }
</style>

<div class="main-container container top-20 maha-page">
	<div class="maha-hero-ca">
		<span class="ca-pill"><i class="bi bi-egg-fried me-1"></i> Chef &amp; Auditor</span>
		<h1 class="mt-2">Request &amp; pay advance</h1>
		<p>Estimated total uses master rates. You pay only the advance % online via Razorpay.</p>
	</div>

	<?php if (!$master) { ?>
		<div class="alert alert-warning">Chef/Auditor pricing is not set up yet. Please contact support.</div>
	<?php } else { ?>

	<div class="card ca-card mb-3">
		<div class="card-body">
			<label class="form-label text-muted small mb-2">Service</label>
			<div class="btn-group w-100" role="group">
				<input type="radio" class="btn-check" name="ca_type" id="ca_chef" value="chef" autocomplete="off" <?php echo $chefOn ? 'checked' : ''; ?> <?php echo !$chefOn ? 'disabled' : ''; ?>>
				<label class="btn btn-outline-default <?php echo !$chefOn ? 'disabled opacity-50' : ''; ?>" for="ca_chef"><i class="bi bi-egg-fried"></i> Chef</label>
				<input type="radio" class="btn-check" name="ca_type" id="ca_aud" value="auditor" autocomplete="off" <?php echo ($audOn && !$chefOn) ? 'checked' : ''; ?> <?php echo !$audOn ? 'disabled' : ''; ?>>
				<label class="btn btn-outline-default <?php echo !$audOn ? 'disabled opacity-50' : ''; ?>" for="ca_aud"><i class="bi bi-clipboard-check"></i> Auditor</label>
			</div>
			<?php if (!$chefOn) { ?><p class="small text-danger mt-2 mb-0">Chef is inactive in master.</p><?php } ?>
			<?php if (!$audOn) { ?><p class="small text-danger mt-2 mb-0">Auditor is inactive in master.</p><?php } ?>

			<div id="ca_chef_fields" class="mt-3" style="<?php echo $chefOn ? '' : 'display:none;'; ?>">
				<label class="form-label">Hours required</label>
				<input type="number" class="form-control" id="ca_hours" min="0.5" max="500" step="0.5" value="2" placeholder="e.g. 2">
				<small class="text-muted">Example: 2 hrs × ₹<?php echo number_format((float) $master['chef_hourly_rate'], 2); ?>/hr</small>
			</div>

			<div id="ca_aud_fields" class="mt-3" style="<?php echo ($audOn && !$chefOn) ? '' : 'display:none;'; ?>">
				<label class="form-label">Number of shops</label>
				<input type="number" class="form-control" id="ca_shops" min="1" max="10000" step="1" value="1">
				<small class="text-muted">₹<?php echo number_format((float) $master['auditor_shop_rate'], 2); ?> per shop</small>
			</div>

			<div class="mt-3">
				<label class="form-label">Notes (optional)</label>
				<input type="text" class="form-control" id="ca_notes" maxlength="500" placeholder="Location, date preference…">
			</div>
		</div>
	</div>

	<div class="card ca-card mb-3" id="ca_calc_box">
		<div class="card-body">
			<div class="row g-2 align-items-center">
				<div class="col-6">
					<p class="text-muted size-12 mb-0">Estimated total</p>
					<h4 class="mb-0" id="ca_total">₹0.00</h4>
				</div>
				<div class="col-6 text-end">
					<p class="text-muted size-12 mb-0">Advance (<span id="ca_adv_pct">0</span>%)</p>
					<h4 class="mb-0 text-success" id="ca_advance">₹0.00</h4>
				</div>
			</div>
			<hr class="my-2">
			<p class="small text-secondary mb-0" id="ca_line"></p>
		</div>
	</div>

	<div class="d-grid gap-2 mb-4">
		<button type="button" class="btn btn-default btn-lg shadow-sm" id="ca_pay_btn" <?php echo ($chefOn || $audOn) ? '' : 'disabled'; ?>>
			<i class="bi bi-lock-fill me-1"></i> Pay advance with Razorpay
		</button>
	</div>

	<div class="text-center small text-muted mb-3">
		<i class="bi bi-shield-check"></i> Secured by Razorpay · INR only
	</div>
	<?php } ?>
</div>

</main>
<?php include 'footer.php'; ?>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script src="assets/js/jquery-3.3.1.min.js"></script>
<script src="assets/js/popper.min.js"></script>
<script src="assets/vendor/bootstrap-5/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
<script src="assets/js/color-scheme.js"></script>
<script src="assets/js/pwa-services.js"></script>
<script src="assets/js/app.js"></script>
<script>
(function () {
	var master = <?php echo $master ? json_encode([
		'chef_hourly_rate' => (float) $master['chef_hourly_rate'],
		'chef_advance_percent' => (float) $master['chef_advance_percent'],
		'auditor_shop_rate' => (float) $master['auditor_shop_rate'],
		'auditor_advance_percent' => (float) $master['auditor_advance_percent'],
		'chef_status' => (int) $master['chef_status'],
		'auditor_status' => (int) $master['auditor_status'],
	]) : 'null'; ?>;
	var myPhone = <?php echo json_encode($myPhone); ?>;

	function currentType() {
		var c = document.getElementById('ca_chef');
		if (c && c.checked) return 'chef';
		return 'auditor';
	}

	function recalc() {
		if (!master) return;
		var total = 0, advPct = 0, line = '';
		if (currentType() === 'chef') {
			var h = parseFloat(document.getElementById('ca_hours').value) || 0;
			total = Math.round(master.chef_hourly_rate * h * 100) / 100;
			advPct = master.chef_advance_percent;
			line = 'Chef: ' + h + ' hr × ₹' + master.chef_hourly_rate.toFixed(2) + '/hr';
		} else {
			var s = parseInt(document.getElementById('ca_shops').value, 10) || 0;
			total = Math.round(master.auditor_shop_rate * s * 100) / 100;
			advPct = master.auditor_advance_percent;
			line = 'Auditor: ' + s + ' shop(s) × ₹' + master.auditor_shop_rate.toFixed(2);
		}
		var adv = Math.round(total * (advPct / 100) * 100) / 100;
		document.getElementById('ca_total').textContent = '₹' + total.toFixed(2);
		document.getElementById('ca_advance').textContent = '₹' + adv.toFixed(2);
		document.getElementById('ca_adv_pct').textContent = advPct.toFixed(2);
		document.getElementById('ca_line').textContent = line;
	}

	function toggleFields() {
		var chef = currentType() === 'chef';
		document.getElementById('ca_chef_fields').style.display = chef ? 'block' : 'none';
		document.getElementById('ca_aud_fields').style.display = chef ? 'none' : 'block';
		recalc();
	}

	if (master) {
		document.querySelectorAll('input[name="ca_type"]').forEach(function (el) {
			el.addEventListener('change', toggleFields);
		});
		var hEl = document.getElementById('ca_hours');
		var sEl = document.getElementById('ca_shops');
		if (hEl) hEl.addEventListener('input', recalc);
		if (sEl) sEl.addEventListener('input', recalc);
		toggleFields();
	}

	document.getElementById('ca_pay_btn') && document.getElementById('ca_pay_btn').addEventListener('click', function () {
		if (!master) return;
		var notes = (document.getElementById('ca_notes') || {}).value || '';
		var fd = new FormData();
		fd.append('request_type', currentType());
		fd.append('notes', notes);
		if (currentType() === 'chef') {
			fd.append('chef_hours', document.getElementById('ca_hours').value);
		} else {
			fd.append('auditor_shops', document.getElementById('ca_shops').value);
		}
		var btn = this;
		btn.disabled = true;
		fetch('ajax_files/ajax_chef_auditor_create_order.php', { method: 'POST', body: fd })
			.then(function (r) { return r.json(); })
			.then(function (data) {
				if (!data.ok) {
					alert(data.error || 'Could not start payment.');
					btn.disabled = false;
					return;
				}
				var options = {
					key: data.key_id,
					amount: data.amount,
					currency: data.currency || 'INR',
					name: data.name || 'Maha Buddy',
					description: data.description || '',
					order_id: data.order_id,
					prefill: { contact: myPhone || '', email: '' },
					handler: function (resp) {
						var vfd = new FormData();
						vfd.append('request_id', data.request_id);
						vfd.append('razorpay_order_id', resp.razorpay_order_id);
						vfd.append('razorpay_payment_id', resp.razorpay_payment_id);
						vfd.append('razorpay_signature', resp.razorpay_signature);
						fetch('ajax_files/ajax_chef_auditor_verify_payment.php', { method: 'POST', body: vfd })
							.then(function (r) { return r.json(); })
							.then(function (vr) {
								if (vr.ok) {
									alert(vr.message || 'Payment successful.');
									window.location.href = 'home.php';
								} else {
									alert(vr.error || 'Verification failed. If money was debited, contact support with payment id.');
								}
								btn.disabled = false;
							})
							.catch(function () {
								alert('Network error during verification.');
								btn.disabled = false;
							});
					},
					modal: {
						ondismiss: function () { btn.disabled = false; }
					}
				};
				var rzp = new Razorpay(options);
				rzp.open();
			})
			.catch(function () {
				alert('Network error.');
				btn.disabled = false;
			});
	});
})();
</script>
</body>
</html>
