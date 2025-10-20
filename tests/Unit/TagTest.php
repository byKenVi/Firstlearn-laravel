<?php
namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use app\Service\Tag;

class TagTest extends TestCase
{
   public function test_le_retour_dun_tableau_avec_un_element(){
    $resultat = Tag::toarray("simple");

    $this->assertSame(["simple"], $resultat);

   }

   public function test_deux_mots_separes_par_une_virgule(){
        $resultat = Tag::toarray("simple");


        $this->assertEqual(["simple", "Radiant"], $resultat);

   }
}