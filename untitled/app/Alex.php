<?php
interface Mapper
{
 public function getWolf();
 public function getEagle();
 public function getDog();
}

trait Helper
{
    public function hello()
    {
        echo 'Hello world';
    }

}