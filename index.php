<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
    <?php
       $categories = ["Laptops", "Phones", "Accessories", "Audio"];
       echo(implode(",",$categories));
       foreach ($categories as $category){
         echo $category."<br>";

       } 
       $products=[
           [ "nem" =>"saya","price" =>67363, "stock" =>12],
           ["nem" =>"sayangma","price" =>222,"stock" =>10] 
            ];
         //echo $product["nem"];
         // foreach($product as $productkey =>$productvalue){
         //    echo"{$productkey}:{$productvalue}<br>";
         //   }  
         //foreach($products as $product){
         //   foreach ($product as $item){
         //       echo 
         //   }
         //}  
         $filteredProduct = array_filter($products, fn( $value)=>$value["price"]>500);  
         print_r($filteredProduct);  
         $mappedProduct = array_map(fn($value) => $value["nem"],$products);
         print_r($mappedProduct);
         $reducedProduct = array_reduce($products,fn($sum,$value)=>$sum + ($value["price"]*$value["stock"]),0);
         print_r($reducedProduct);
         $countstock = array_reduce($products,fn($count,$product)=>$count+($product["stock"]>0?1:0),0);
         print_r($countstock+/9);
       


    ?>
</body>
</html>

