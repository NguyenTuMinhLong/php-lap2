<?php
header('Content-Type: application/json; charset=utf-8');

$cameras = [
  ["img"=>"1.jpg","name"=>"Canon SX730 HS (Hàng Nhập Khẩu)","new"=>7690000,"old"=>9370000],
  ["img"=>"2.jpg","name"=>"Canon SX720 HS (Hàng Nhập Khẩu)","new"=>6290000,"old"=>7870000],
  ["img"=>"3.jpg","name"=>"Canon SX620 HS (Hàng Nhập Khẩu)","new"=>4890000,"old"=>6240000],
  ["img"=>"1.jpg","name"=>"Canon SX730 HS (Hàng Chính Hãng)","new"=>9170000,"old"=>10620000],
  ["img"=>"2.jpg","name"=>"Canon G3X (Lê Bảo Minh)","new"=>16990000,"old"=>22500000],
  ["img"=>"3.jpg","name"=>"Canon G9X Mark II","new"=>9490000,"old"=>12000000],
];

echo json_encode($cameras, JSON_UNESCAPED_UNICODE);
