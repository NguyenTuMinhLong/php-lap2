<!-- Write a PHP program to identify the email addresses which are not unique. -->
<!DOCTYPE html>
<html>  
    <body>
        <?php
    //        $my_array = [
    //       "a@vtc.vn",
    //       "b@vtc.vn",
    //       "a@vtc.vn",
    //       "c@vtc.vn",
    //       "b@vtc.vn"
    // ];
    //    // mảng trùng
    //     $same = [];
    //     // sort 
    //     natcasesort($my_array);
    //     reset($my_array);

    //     $old_key = NULL;
    //     $old_value = NULL;

    //     foreach ($my_array as $key => $value) {
    //             if ($value === NULL){
    //                     continue;
    //             } 
    //             if ($value === $old_value){
    //                  $same[$old_key] = $old_value;
    //                  $same[$key] = $value;
    //             } 
    //             $old_key = $key;
    //             $old_value = $value;
    //     }
    //     echo "Email addresses which are not unique: ";
    //     foreach ($same as $email) {
    //         echo $email . "<br>";
    //     }

        // cách khác
        
// Mảng email mẫu
$emails = [
    'user1@com',
    'user2@com',
    'user1@com', 
    'user3@com',
    'user4@com',
    'user2@com', 
    'user1@com', 
];

// 1. Đếm số lần xuất hiện của mỗi email
$emailCounts = array_count_values($emails);

// 2. Tìm và liệt kê các email không duy nhất
echo "Các email không duy nhất (trùng lặp):\n<br>";
$nonUniqueEmails = [];
foreach ($emailCounts as $email => $count) {
    if ($count > 1) {
        $nonUniqueEmails[] = $email;
        echo "- " . $email . " (Xuất hiện: " . $count . " lần)\n<br>";
    }
}
?>
</body>
</html>






