<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Teste extends CI_Controller {

  public function index()
  {

    $this->load->view('teste');
    //$this->load->view('teste_googlemaps');
  }


  public function decript()
  {
    $this->load->library('TripleDES');
    $senha_criptografada = $this->input->post('senha_criptografada');
    $senha_original = $this->input->post('senha_original');

    $encriptPass = $this->tripledes->encrypt($senha_original);
    $decriptPass = $this->tripledes->decrypt($senha_criptografada);
    

    echo "Senha Criptografada: " .$encriptPass  . "<br>";
    echo "Senha Original: " . $decriptPass . "<br>";
    echo ">>>".$senha_criptografada;
  }
}
