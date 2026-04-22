<?php

// استدعاء الاتصال بقاعدة البيانات
include("insert.php");

// أخذ رقم الطلب من الرابط (GET) وتحويله لرقم صحيح للحماية
$id = intval($_GET['id']);

// جلب بيانات الطلب من جدول orders
$order = mysqli_fetch_array(
    mysqli_query($con, "SELECT * FROM orders WHERE id=$id")
);

// جلب جميع المنتجات الخاصة بهذا الطلب من جدول order_items
$items = mysqli_query(
    $con, "SELECT * FROM order_items WHERE order_id=$id"
);

// رقم واتساب المتجر (يمكنك تغييره)
$whatsapp_number = "966500000000"; // استبدل برقمك
$whatsapp_message = "مرحباً، أريد تأكيد الطلب رقم #" . $id;
$whatsapp_url = "https://wa.me/" . $whatsapp_number . "?text=" . urlencode($whatsapp_message);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

<!-- ترميز لدعم العربية -->
<meta charset="UTF-8">

<!-- عنوان الصفحة -->
<title>فاتورة</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* خلفية الصفحة */
body{
    background: linear-gradient(135deg, #c9b6ff, #6f42c1);
    font-family: 'Tajawal', sans-serif;
}

/* صندوق الفاتورة */
.invoice-box{
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

/* عنوان الفاتورة */
.title{
    color:#6f42c1;
    font-weight:bold;
}

/* رأس الجدول */
.table th{
    background:#6f42c1;
    color:white;
}

/* المجموع */
.total{
    font-size:20px;
    font-weight:bold;
    color:#8e44ad;
}

/* زر الطباعة */
.btn-print{
    background:#6f42c1;
    color:white;
    border-radius:10px;
}

/* تأثير hover */
.btn-print:hover{
    background:#5a35a0;
}

/* زر واتساب */
.btn-whatsapp{
    background:#25D366;
    color:white;
    border-radius:10px;
}

.btn-whatsapp:hover{
    background:#128C7E;
    color:white;
}

/* حالة الطلب */
.status-badge{
    display:inline-block;
    padding:5px 15px;
    border-radius:20px;
    font-size:14px;
    font-weight:bold;
}

.status-pending{
    background:#ffc107;
    color:#856404;
}

.status-completed{
    background:#28a745;
    color:white;
}

.status-cancelled{
    background:#dc3545;
    color:white;
}
</style>

</head>

<body>

<div class="container mt-5">

<!-- صندوق الفاتورة -->
<div class="invoice-box">

<!-- عنوان الفاتورة + التاريخ -->
<div class="d-flex justify-content-between mb-4">

    <!-- عرض رقم الطلب -->
    <h3 class="title">🧾 فاتورة رقم #<?php echo $id; ?></h3>

    <!-- عرض تاريخ اليوم -->
    <span><?php echo date("Y-m-d"); ?></span>
</div>

<!-- معلومات العميل وطريقة الدفع -->
<div class="row mb-4">
    <div class="col-md-6">
        <strong>👤 اسم العميل:</strong> <?php echo isset($order['customer_name']) ? $order['customer_name'] : 'غير محدد'; ?>
    </div>
    <div class="col-md-6">
        <strong>📞 رقم الهاتف:</strong> <?php echo isset($order['phone']) ? $order['phone'] : 'غير محدد'; ?>
    </div>
    <div class="col-md-6 mt-2">
        <strong>📍 العنوان:</strong> <?php echo isset($order['address']) ? $order['address'] : 'غير محدد'; ?>
    </div>
    <div class="col-md-6 mt-2">
        <strong>💳 طريقة الدفع:</strong> 
        <?php 
        if(isset($order['payment_method'])){
            if($order['payment_method'] == 'card'){
                echo '💳 الدفع بالبطاقة';
            } else {
                echo '💵 الدفع عند الاستلام';
            }
        } else {
            echo 'غير محدد';
        }
        ?>
    </div>
    <div class="col-md-6 mt-2">
        <strong>📦 حالة الطلب:</strong>
        <?php 
        $status = isset($order['status']) ? $order['status'] : 'pending';
        $status_text = '';
        $status_class = '';
        if($status == 'pending'){
            $status_text = 'قيد المراجعة';
            $status_class = 'status-pending';
        } elseif($status == 'completed'){
            $status_text = 'تم التوصيل';
            $status_class = 'status-completed';
        } else {
            $status_text = 'ملغي';
            $status_class = 'status-cancelled';
        }
        ?>
        <span class="status-badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
    </div>
</div>

<!-- جدول المنتجات -->
<table class="table table-bordered text-center">

<thead>
<tr>
<th>المنتج</th>
<th>السعر</th>
<th>الكمية</th>
<th>الإجمالي</th>
</tr>
</thead>

<tbody>

<!-- حلقة لعرض كل منتج في الطلب -->
<?php while($row = mysqli_fetch_array($items)){ ?>
<tr>

<!-- اسم المنتج -->
<td><?php echo $row['name']; ?></td>

<!-- السعر -->
<td><?php echo $row['price']; ?> ريال</td>

<!-- الكمية -->
<td><?php echo $row['quantity']; ?></td>

<!-- الإجمالي (السعر × الكمية) -->
<td><?php echo $row['price'] * $row['quantity']; ?> ريال</td>

</tr>
<?php } ?>

</tbody>

</table>

<!-- عرض المجموع الكلي -->
<div class="text-end total">
💰 المجموع الكلي: <?php echo $order['total']; ?> ريال
</div>

<hr>

<!-- أزرار التحكم -->
<div class="d-flex justify-content-between mt-3">

<!-- زر طباعة الفاتورة -->
<button onclick="window.print()" class="btn btn-print">
🖨️ طباعة
</button>

<!-- زر واتساب للتواصل -->
<a href="<?php echo "https://wa.me/967770940009"; ?>" target="_blank" class="btn btn-whatsapp">
📱 تواصل واتساب لتأكيد الطلب
</a>
<!-- الرجوع للمتجر -->
<a href="index.php" class="btn btn-print">
🔙 الرجوع للمتجر
</a>

</div>

<?php if(isset($order['payment_method']) && $order['payment_method'] == 'cod'){ ?>
<div class="alert alert-info mt-3 text-center">
    <strong>📦 ملاحظة:</strong> تم اختيار الدفع عند الاستلام. سيتم التواصل معك عبر واتساب أو الهاتف لتأكيد الطلب وتحديد موعد التوصيل.
</div>
<?php } ?>

</div>

</div>

</body>
</html>