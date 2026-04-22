<?php
include('insert.php');

$total = 0;
$items = [];

if(isset($_POST['products'])){
    $products = $_POST['products'];
    $qty = $_POST['qty'];

    foreach($products as $id){
        $result = mysqli_query($con, "SELECT * FROM addcard WHERE id=$id");
        $row = mysqli_fetch_array($result);

        $price = (float)$row['price'];
        $quantity = (int)$qty[$id];
        $item_total = $price * $quantity;

        $total += $item_total;

        $items[] = [
            'name' => $row['name'],
            'price' => $price,
            'quantity' => $quantity,
            'total' => $item_total
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>الدفع</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg, #c9b6ff, #6f42c1);
    font-family: 'Tajawal', sans-serif;
}

.card-box{
    background: #ffffff;
    padding:25px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
}

.title{
    font-weight:bold;
    margin-bottom:20px;
    color:#6f42c1;
}

.item{
    display:flex;
    justify-content:space-between;
    margin-bottom:10px;
}

.total-box{
    font-size:20px;
    font-weight:bold;
    margin-top:15px;
    color:#8e44ad;
}

.btn-pay{
    background:#6f42c1;
    color:white;
    border-radius:10px;
    transition:0.3s;
}

.btn-pay:hover{
    background:#5a35a0;
}

.btn-cod{
    background:#28a745;
    color:white;
    border-radius:10px;
    transition:0.3s;
}

.btn-cod:hover{
    background:#218838;
}

input, select{
    border-radius:10px !important;
    border:1px solid #ddd;
}

.payment-method{
    background:#f8f9fa;
    border-radius:10px;
    padding:15px;
    margin-bottom:15px;
    cursor:pointer;
    transition:0.3s;
}

.payment-method:hover{
    background:#e9ecef;
}

.payment-method.active{
    border:2px solid #6f42c1;
    background:#f3e8ff;
}

.payment-details{
    display:none;
    margin-top:15px;
    padding:15px;
    background:#f8f9fa;
    border-radius:10px;
}
</style>
</head>

<body>

<div class="container mt-5">

<div class="row">

<!-- 🧾 ملخص الطلب -->
<div class="col-md-5">
<div class="card-box">

<h4 class="title">🧾 ملخص الطلب</h4>

<?php foreach($items as $item){ ?>
    <div class="item">
        <span><?php echo $item['name']; ?> × <?php echo $item['quantity']; ?></span>
        <span><?php echo $item['total']; ?> $</span>
    </div>
<?php } ?>

<hr>

<div class="total-box">
💰 الإجمالي: <?php echo $total; ?> $
</div>

</div>
</div>

<!-- 💳 الدفع -->
<div class="col-md-7">
<div class="card-box">

<h4 class="title">💳 طريقة الدفع</h4>

<form action="buy.php" method="post" id="paymentForm">

<input type="hidden" name="total" value="<?php echo $total; ?>">
<input type="hidden" name="payment_method" id="payment_method" value="card">

<div class="payment-method" onclick="selectPayment('card')" id="method-card">
    <div class="form-check">
        <input class="form-check-input" type="radio" name="payment_radio" value="card" checked onchange="selectPayment('card')">
        <label class="form-check-label">
            💳 الدفع بالبطاقة الائتمانية
        </label>
    </div>
</div>

<div class="payment-method" onclick="selectPayment('cod')" id="method-cod">
    <div class="form-check">
        <input class="form-check-input" type="radio" name="payment_radio" value="cod" onchange="selectPayment('cod')">
        <label class="form-check-label">
            💵 الدفع عند الاستلام (Cash on Delivery)
        </label>
    </div>
</div>

<!-- تفاصيل الدفع بالبطاقة -->
<div id="card-details" class="payment-details">
    <div class="mb-3">
        <label>👤 الاسم الكامل</label>
        <input type="text" name="name" class="form-control" id="card_name">
    </div>

    <div class="mb-3">
        <label>💳 رقم البطاقة</label>
        <input type="text" name="card" class="form-control" maxlength="16" id="card_number">
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label>📅 تاريخ الانتهاء</label>
            <input type="text" class="form-control" placeholder="MM/YY" id="card_expiry">
        </div>

        <div class="col-md-6 mb-3">
            <label>🔒 CVV</label>
            <input type="text" class="form-control" maxlength="3" id="card_cvv">
        </div>
    </div>
</div>

<!-- تفاصيل الدفع عند الاستلام -->
<div id="cod-details" class="payment-details">
    <div class="alert alert-info">
        <strong>📦 الدفع عند الاستلام</strong><br>
        ستدفع قيمة الطلب عند استلام المنتج. سيتم التواصل معك لتأكيد الطلب.
    </div>
    <div class="mb-3">
        <label>👤 الاسم الكامل</label>
        <input type="text" name="name_cod" class="form-control" id="cod_name">
    </div>
</div>

<div class="mb-3">
    <label>📍 العنوان</label>
    <input type="text" name="address" class="form-control" required>
</div>

<div class="mb-3">
    <label>📞 رقم الهاتف (للتوصيل)</label>
    <input type="tel" name="phone" class="form-control" placeholder="05xxxxxxxx" required>
</div>

<button type="submit" class="btn btn-pay w-100" id="submitBtn">
🚀 تأكيد الطلب
</button>

</form>

</div>
</div>

</div>

</div>

<script>
function selectPayment(method) {
    // تحديث الحقل المخفي
    document.getElementById('payment_method').value = method;
    
    // إزالة التحديد من جميع الطرق
    document.getElementById('method-card').classList.remove('active');
    document.getElementById('method-cod').classList.remove('active');
    
    // إضافة التحديد للطريقة المختارة
    document.getElementById('method-' + method).classList.add('active');
    
    // إظهار/إخفاء التفاصيل
    if(method === 'card') {
        document.getElementById('card-details').style.display = 'block';
        document.getElementById('cod-details').style.display = 'none';
        // جعل الحقول مطلوبة للبطاقة
        document.getElementById('card_name').required = true;
        document.getElementById('card_number').required = true;
        document.getElementById('card_expiry').required = true;
        document.getElementById('card_cvv').required = true;
        document.getElementById('cod_name').required = false;
    } else {
        document.getElementById('card-details').style.display = 'none';
        document.getElementById('cod-details').style.display = 'block';
        // جعل الحقول مطلوبة للدفع عند الاستلام
        document.getElementById('card_name').required = false;
        document.getElementById('card_number').required = false;
        document.getElementById('card_expiry').required = false;
        document.getElementById('card_cvv').required = false;
        document.getElementById('cod_name').required = true;
    }
}

// تفعيل طريقة الدفع الافتراضية (بطاقة)
selectPayment('card');
</script>

</body>
</html>