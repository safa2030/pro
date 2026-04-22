<?php

// استدعاء ملف الاتصال بقاعدة البيانات
include("insert.php");

// جلب جميع المنتجات الموجودة في جدول السلة (addcard)
$res = mysqli_query($con, "SELECT * FROM addcard");

// متغير لحساب المجموع الكلي للطلب
$total = 0;

// مصفوفة لتخزين المنتجات مؤقتًا
$items = [];

// حلقة تمر على كل منتج في السلة
while($row = mysqli_fetch_array($res)){

    // تحويل السعر إلى رقم (float)
    $price = (float)$row['price'];

    // الكمية
    $quantity = (int)$row['quantity'];

    // حساب سعر هذا المنتج (السعر × الكمية)
    $item_total = $price * $quantity;

    // إضافة سعر المنتج إلى المجموع الكلي
    $total += $item_total;

    // تخزين بيانات المنتج داخل المصفوفة
    $items[] = [
        'id' => $row['id'],
        'name' => $row['name'],
        'price' => $price,
        'quantity' => $quantity
    ];
}

// أخذ البيانات من الفورم
$payment_method = isset($_POST['payment_method']) ? $_POST['payment_method'] : 'card';
$address = isset($_POST['address']) ? $_POST['address'] : '';
$phone = isset($_POST['phone']) ? $_POST['phone'] : '';

// تحديد اسم العميل حسب طريقة الدفع
if($payment_method == 'card'){
    $customer_name = isset($_POST['name']) ? $_POST['name'] : '';
} else {
    $customer_name = isset($_POST['name_cod']) ? $_POST['name_cod'] : '';
}

// إدخال طلب جديد في جدول orders مع المجموع الكلي وطريقة الدفع ورقم الهاتف
mysqli_query($con, "INSERT INTO orders (total, payment_method, customer_name, address, phone, status) 
                    VALUES ($total, '$payment_method', '$customer_name', '$address', '$phone', 'pending')");

// جلب رقم الطلب الذي تم إدخاله (Auto Increment ID)
$order_id = mysqli_insert_id($con);

// حلقة لإضافة تفاصيل كل منتج داخل جدول order_items
foreach($items as $item){
    mysqli_query($con, "INSERT INTO order_items (order_id, name, price, quantity)
    VALUES ($order_id, '{$item['name']}', '{$item['price']}', '{$item['quantity']}')");
}

// حذف جميع المنتجات من السلة بعد إتمام الطلب
mysqli_query($con, "DELETE FROM addcard");

// تحويل المستخدم إلى صفحة الفاتورة مع تمرير رقم الطلب في الرابط
header("Location: invoice.php?id=".$order_id);

// إيقاف تنفيذ الكود
exit();

?>