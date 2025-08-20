<?php

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;

class WebSocket implements MessageComponentInterface {

    private $tripleDES;
    private $atendimentoCtrl;
    private $personCtrl;
    private $interacaoCtrl;
    private $dispositivoCtrl;
    private $NotificationCtrl;
    private $errorLogCtrl;
    private $anexoIntecaoCtrl;
    private $fileUpload;

    public function __construct() {
        $this->clients = new \SplObjectStorage;
        echo "\nSERVIDOR INICIALIZADO\n";
    }

    public function onOpen(ConnectionInterface $conn) {
        __loadCMS("TripleDES");
        $this->tripleDES = new TripleDES();

        __loadCMS("AtendimentoCtrl");
        $this->atendimentoCtrl = new AtendimentoCtrl();

        __loadCMS("PersonCtrl");
        $this->personCtrl = new PersonCtrl();

        __loadCMS("InteracaoCtrl");
        $this->interacaoCtrl = new InteracaoCtrl();

        __loadCMS("DispositivoCtrl");
        $this->dispositivoCtrl = new DispositivoCtrl();

        __loadCMS("ErrorLogCtrl");
        $this->errorLogCtrl = new ErrorLogCtrl();

        __loadCMS("NotificationCtrl");
        $this->NotificationCtrl = new NotificationCtrl();

        __loadCMS("GenericCtrl");
        $this->anexoIntecaoCtrl = new GenericCtrl("AnexoInteracao");

        __loadCMS("FileUpload");
        $this->fileUpload = new FileUpload();
        
        try {
            $parametros = explode('&', $conn->httpRequest->getUri()->getQuery());
            $atendimentoId = $this->tripleDES->decrypt(explode('=', $parametros[0])[1]);
            $personId = $this->tripleDES->decrypt(explode('=', $parametros[1])[1]);
            $triagem = explode('=', $parametros[2])[1];

            if (is_numeric($atendimentoId) && is_numeric($personId)) {
                $conn->atendimentoId = $atendimentoId;
                $conn->personId = $personId;
                $usuario = $this->personCtrl->getObject($personId);
                $atendimento = $this->atendimentoCtrl->getObject($atendimentoId);

                if ($triagem == 'true') {
                    $conn->triagem = true;
                    if ($usuario instanceof Entity\MedicoAssistente || $usuario instanceof Entity\Usuario || $usuario instanceof Entity\Entidade) {
                        if (count($this->clients) > 0) {
                            foreach ($this->clients as $client) {
                                if (($atendimentoId == $client->atendimentoId) && ($client->triagem == true)) {
                                    $conn->close();
                                } else {
                                    echo "\nConexão estabelecida.! Atendimento: (" . $atendimento->getId() . ") | Usuario: (" . $usuario->getId() . ") | Triagem: (TRUE)\n";
                                    $this->clients->attach($conn);
                                }
                            }
                        } else {
                            echo "\nConexão estabelecida.! Atendimento: (" . $atendimento->getId() . ") | Usuario: (" . $usuario->getId() . ") | Triagem: (TRUE)\n";
                            $this->clients->attach($conn);
                        }
                    } else {
                        $conn->close();
                    }
                } else if ($triagem == 'false') {
                    $conn->triagem = false;
                    if ($usuario instanceof Entity\MedicoAssistente || $usuario instanceof Entity\MedicoConsultor) {
                        if ($atendimento instanceof Entity\Atendimento) {
                            $this->interacaoCtrl->setRecebidaInteracoesChat($atendimento, $usuario);

                            $this->clients->attach($conn);
                            echo "\nConexão estabelecida.! Atendimento: (" . $atendimento->getId() . ") | Medico: (" . $usuario->getId() . ") | Triagem: (FALSE)\n";
                        } else {
                            $conn->close();
                        }
                    } else {
                        $conn->close();
                    }
                }
            }
        } catch (Exception $ex) {
            $this->errorLogCtrl->registerErrorChat($ex->getMessage(), 'OPEN', $conn);
            echo '\nErro na Conexão: (' . $ex->getMessage() . ')\n';
            $conn->close();
        }
    }

    public function onMessage(ConnectionInterface $conn, $json) {
        try {
            $parametros = explode('&', $conn->httpRequest->getUri()->getQuery());
            $atendimentoId = $this->tripleDES->decrypt(explode('=', $parametros[0])[1]);
            $personId = $this->tripleDES->decrypt(explode('=', $parametros[1])[1]);

            if (is_numeric($atendimentoId) && is_numeric($personId)) {
                $mensagem = json_decode($json);

                $medico = $this->personCtrl->getObject($personId);

                if ($medico instanceof Entity\MedicoAssistente || $medico instanceof Entity\MedicoConsultor) {
                    $data = null;
                    if ($mensagem->type == 'confirm') {
                        $data = $this->handleMensagemConfirmacao($conn, $atendimentoId, $mensagem, $medico);
                    } else if ($mensagem->type == 'shutdown') {
                        $partes = explode(' ', $medico->getName());
                        $data = array(
                            'type' => 'shutdown',
                            'message' => null,
                            'first_name' => array_shift($partes),
                            'last_name' => array_pop($partes),
                            'date' => date('d/m/Y'),
                            'hour' => date('H:i'),
                        );
                    } else if ($mensagem->type == 'text') {
                        $data = $this->handleMensagemTexto($conn, $atendimentoId, $mensagem, $medico);
                    } else if ($mensagem->type == 'audio') {
                        $data = $this->handleMensagemAudio($conn, $atendimentoId, $mensagem, $medico);
                    } else if ($mensagem->type == 'file') {
                        $data = $this->handleMensagemFile($conn, $atendimentoId, $mensagem, $medico);
                    }
                    if ($data != null && $mensagem->type != 'shutdown') {
                        foreach ($this->clients as $client) {
                            if ($atendimentoId == $client->atendimentoId) {
                                $data['to'] = ($client->personId == $personId ? 'me' : 'user');

                                $send = true;
                                if ($mensagem->type == 'audio' && $client->personId == $personId && $mensagem->device != 'web') {
                                    $send = false;
                                }
                                if ($send == true) {
                                    $client->send(json_encode($this->utf8_converter($data)));
                                }
                            }
                        }
                    } else if ($mensagem->type == 'shutdown') {
                        foreach ($this->clients as $client) {
                            if (($atendimentoId == $client->atendimentoId) && ($client->resourceId != $conn->resourceId)) {
                                $data['to'] = ($client->personId == $personId ? 'me' : 'user');
                                $client->send(json_encode($this->utf8_converter($data)));
                            }
                        }
                    }
                }
            }
        } catch (Exception $ex) {
            $this->errorLogCtrl->registerErrorChat($ex->getMessage(), 'OPEN', $conn);
            echo '\nErro na Mensagem: (' . $e->getMessage() . ')\n';
        }
    }

    public function onClose(ConnectionInterface $conn) {
        echo "\nFechando conexão estabelecida.! Atendimento: (" . $conn->atendimentoId . ") | Medico: (" . $conn->personId . ")\n";
        $this->clients->detach($conn);
    }

    public function onError(ConnectionInterface $conn, \Exception $e) {
        print "\nAn error has occurred: {$e->getMessage()}\n";
        $this->errorLogCtrl->registerErrorChat($ex->getMessage(), 'OPEN', $conn);
        $conn->close();
    }

    /**
     * Metodo para confirmar o recebimento da mensagem por um médico
     * 
     * @param type $conn
     * @param type $atendimentoId
     * @param type $mensagem
     * @param type $medico
     */
    private function handleMensagemConfirmacao($conn, $atendimentoId, $mensagem, $medico) {
        try {
            $data = null;
            $interacao = $this->interacaoCtrl->getObject($mensagem->interacao_id);
            if ($interacao instanceof Entity\Interacao) {
                $interacao->setRecebida(true);
                $this->interacaoCtrl->save($interacao);
            }
        } catch (Exception $ex) {
            $this->errorLogCtrl->registerErrorChat($ex->getMessage(), 'handleMensagemConfirmacao', $conn);
        }
    }

    /**
     * Realiza o tratamento da mensagem de texto puro
     */
    private function handleMensagemTexto($conn, $atendimentoId, $mensagem, $medico) {
        $data = null;
        try {
            $atendimento = $this->atendimentoCtrl->getObject($atendimentoId);
            if ($atendimento instanceof \Entity\Atendimento) {
                $interacao = new \Entity\Interacao();
                $interacao->setAtendimento($atendimento);
                $interacao->setDescricao($mensagem->message);
                $interacao->setDtCadastro(date('Y-m-d'));
                $interacao->setHrCadastro(date('H:i:s'));
                $interacao->setMedico($medico);

                if ($mensagem->device == 'web') {
                    $interacao->setIp($conn->httpRequest->getUri()->getHost());
                } else {
                    $dispositivoId = $this->tripleDES->decrypt($mensagem->device->id);
                    if (is_numeric($dispositivoId)) {
                        $dispositivo = $this->dispositivoCtrl->getObject($dispositivoId);
                        if ($dispositivo instanceof Entity\Dispositivo) {
                            $interacao->setDispositivo($dispositivo);
                            $interacao->setMobile(true);
                        }
                    }
                }
                $interacao = $this->interacaoCtrl->save($interacao);

                $partes = explode(' ', $medico->getName());
                $data = array(
                    'id' => $interacao->getId(),
                    'type' => 'text',
                    'message' => $interacao->getDescricao(),
                    'first_name' => array_shift($partes),
                    'last_name' => array_pop($partes),
                    'avatar' => $mensagem->device == 'web' ? $medico->getAvatar() : '',
                    'date' => $interacao->getDtCadastro()->format('d/m/Y'),
                    'hour' => $interacao->getHrCadastro()->format('H:i'),
                );
            }
        } catch (Exception $ex) {
            $this->errorLogCtrl->registerErrorChat($ex->getMessage(), 'handleMensagemTexto', $conn);
        }


        return $data;
    }

    /**
     * Realiza o tratamento da mensagem de arquivos
     */
    private function handleMensagemFile($conn, $atendimentoId, $mensagem, $medico) {
        $data = null;
        try {
            $atendimento = $this->atendimentoCtrl->getObject($atendimentoId);
            if ($atendimento instanceof \Entity\Atendimento) {
                $interacao = new \Entity\Interacao();
                $interacao->setAtendimento($atendimento);
                $interacao->setArquivo(true);
                $interacao->setDtCadastro(date('Y-m-d'));
                $interacao->setHrCadastro(date('H:i:s'));
                $interacao->setMedico($medico);

                if ($mensagem->device == 'web') {
                    $interacao->setIp($conn->httpRequest->getUri()->getHost());
                } else {
                    $dispositivoId = $this->tripleDES->decrypt($mensagem->device->id);
                    if (is_numeric($dispositivoId)) {
                        $dispositivo = $this->dispositivoCtrl->getObject($dispositivoId);
                        if ($dispositivo instanceof Entity\Dispositivo) {
                            $interacao->setDispositivo($dispositivo);
                            $interacao->setMobile(true);
                        }
                    }
                }
                $interacao = $this->interacaoCtrl->save($interacao);

                $files = array();
                foreach ($mensagem->files as $arquivo) {

                    $anexo = new Entity\AnexoInteracao();
                    $anexo->setDtCadastro(date("Y-m-d"));
                    $anexo->setHrCadastro(date("H:i:s"));
                    $anexo->setInteracao($interacao);
                    $anexo->setNome($arquivo->name);
                    $anexo->setArquivo(nameForWeb($arquivo->name));

                    if ($this->fileUpload->moveFileTempToFolderInteracao($interacao, nameForWeb($arquivo->name))) {
                        $anexo = $this->anexoIntecaoCtrl->save($anexo);

                        $crypt_id = $this->tripleDES->encrypt('AnexoInteracao|' . $anexo->getId());

                        $file = array(
                            'id' => $interacao->getId(),
                            'crypt_id' => $crypt_id,
                            'name' => $anexo->getArquivo(),
                            'url' => base_url('upload/' . $crypt_id),
                            'imgLoaded' => false,
                            'path' => base_url('uploads/interacoes/' . $anexo->getDtCadastro()->format('Y-m') . '/' . $interacao->getId() . '/' . $anexo->getArquivo()),
                            'extension' => strtolower(pathinfo($anexo->getArquivo(), PATHINFO_EXTENSION))
                        );
                        array_push($files, $file);
                    }
                }

                $partes = explode(' ', $medico->getName());
                $data = array(
                    'id' => $interacao->getId(),
                    'type' => 'file',
                    'first_name' => array_shift($partes),
                    'last_name' => array_pop($partes),
                    'avatar' => $mensagem->device == 'web' ? $medico->getAvatar() : '',
                    'date' => $interacao->getDtCadastro()->format('d/m/Y'),
                    'hour' => $interacao->getHrCadastro()->format('H:i'),
                    'files' => $files
                );
            }
        } catch (Exception $ex) {
            $this->errorLogCtrl->registerErrorChat($ex->getMessage(), 'handleMensagemFile', $conn);
        }
        return $data;
    }

    /**
     * Realiza o tratamento da mensagem de arquivos
     */
    private function handleMensagemAudio($conn, $atendimentoId, $mensagem, $medico) {
        $data = null;
        try {
            $atendimento = $this->atendimentoCtrl->getObject($atendimentoId);
            if ($atendimento instanceof \Entity\Atendimento) {
                $interacao = new \Entity\Interacao();
                $interacao->setAtendimento($atendimento);
                $interacao->setAudio(true);
                $interacao->setDtCadastro(date('Y-m-d'));
                $interacao->setHrCadastro(date('H:i:s'));
                $interacao->setMedico($medico);

                $dispositivoId = $this->tripleDES->decrypt($mensagem->device->id);
                if (is_numeric($dispositivoId)) {
                    $dispositivo = $this->dispositivoCtrl->getObject($dispositivoId);
                    if ($dispositivo instanceof Entity\Dispositivo) {
                        $interacao->setDispositivo($dispositivo);
                        $interacao->setMobile(true);
                    }
                }

                $interacao = $this->interacaoCtrl->save($interacao);

                $anexo = new Entity\AnexoInteracao();
                $anexo->setDtCadastro(date("Y-m-d"));
                $anexo->setHrCadastro(date("H:i:s"));
                $anexo->setInteracao($interacao);
                $anexo->setNome($mensagem->audio);
                $anexo->setArquivo($mensagem->audio);

                if ($this->fileUpload->moveFileTempToFolderInteracao($interacao, $mensagem->audio)) {
                    $anexo = $this->anexoIntecaoCtrl->save($anexo);
                }

                $crypt_id = $this->tripleDES->encrypt('AnexoInteracao|' . $anexo->getId());

                $partes = explode(' ', $medico->getName());
                $data = array(
                    'id' => $interacao->getId(),
                    'type' => 'audio',
                    'first_name' => array_shift($partes),
                    'last_name' => array_pop($partes),
                    'avatar' => $mensagem->device == 'web' ? $medico->getAvatar() : '',
                    'date' => $interacao->getDtCadastro()->format('d/m/Y'),
                    'hour' => $interacao->getHrCadastro()->format('H:i'),
                    'file_path' => base_url('uploads/interacoes/' . $anexo->getDtCadastro()->format('Y-m') . '/' . $interacao->getId() . '/' . $anexo->getArquivo()),
                    'file_name' => $anexo->getArquivo(),
                    'errorsend' => false,
                    'message' => ''
                );
            }
        } catch (Exception $ex) {
            $this->errorLogCtrl->registerErrorChat($ex->getMessage(), 'handleMensagemFile', $conn);
        }
        return $data;
    }

    /**
     * Realiza a conversão do ARRAY para UTF-8 para realizar o retorno via 
     * JSON para a aplicação
     */
    private function utf8_converter($array) {
        if (is_array($array)) {
            array_walk_recursive($array, function ($item, $key) {
                $item = utf8_encode($item);
            });
        } else {
            utf8_encode($array);
        }
        return $array;
    }

}
