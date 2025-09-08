<?php

include_once "db.config.php";


class Fruit
{

    public $id;
    public $name;
    public $price;
    public $offer_price;

    public function __construct($id, $name, $price, $offer_price)
    {
        $this->id = $id;
        $this->name = $name;
        $this->price = $price;
        $this->offer_price = $offer_price;
    }



    public function save()
    {
        global $db;

        $save = $db->query("INSERT INTO products( name, price, offer_price) VALUES('$this->name', '$this->price','$this->offer_price')
        
        ");
        // if ($save) {
        //     return "Data saved successfully";
        // }
    }

    public static function getAll()
    {
        global $db;

        $data = $db-> query("select * from products");

        $html = "<table>";
        $html.= "<tr>
                    <th>id</th>
                    <th>name</th>
                    <th>price</th>
                    <th>offer_price</th>
                    <th>action</th>
                    </tr>";

        while($row =$data->fetch_object()){
             $html.=   "<tr><td>{$row->id}</td><td>{$row->name}</td><td>{$row->price}</td><td>{$row->offer_price}</td><td><button><a href='product.php?EditId={$row->id}'>Edit</a>
                </button><button><a href='product.php?deleteId={$row->id}'>Delete</a></button></td></tr>";
        }           
        $html .= "</table>";
        return  $html;
    }

    public static function delete($id){
        global $db;

        $delete=$db->query("delete from products where id=$id");
        if($delete){
            return true;
        }
    }

    public function update(){
        global $db;

        if (empty($this->id)) {
           return false;
        }
        $update=$db->query("update products set name='$this->name', price='$this->price', offer_price='$this->offer_price' where id='$this->id'");

        if($update){
            return true;
        }
    }

    public static function edit($id){
        global $db;
        $edit= $db->query("select * from products where id=$id");

       $edit=$edit->fetch_assoc();
       if (count($edit)) {
        return $edit;
       }
       return "Data not found";
    }
}


