<?php

namespace Intelipost\Proxy;

/**
 * @author Leonardo Volpatto <leovolpatto@gmail.com>
 */
interface ICotacao {
    
    /**
     * @return \Intelipost\Response\IntelipostMetodosDeEnvioResponse
     */    
    public function ConsultarMetodosDeEnvio();

    /**
     * Lista os metodos de envio da conta (GET /delivery_method).
     * Substitui o ConsultarMetodosDeEnvio(), que usa a rota /info, removida pela Intelipost.
     * Cada item de delivery_methods traz delivery_method_id, name, logistic_provider_id,
     * logistic_provider_name e is_enabled.
     *
     * @return \Intelipost\Response\IntelipostMetodosDeEnvioResponse
     */
    public function ListarMetodosDeEnvio();
    
    /**
     * @param \Intelipost\IntelipostModel\quote_by_product $req
     * @return \Intelipost\Response\IntelipostCotacaoSemVolumeResponse
     * @throws \Intelipost\IntelipostCotacaoException
     */    
    public function CriarCotacaoPorProduto(\Intelipost\IntelipostModel\quote_by_product $req);
    
    /**
     * @param \Intelipost\IntelipostModel\quote $req
     * @return \Intelipost\Response\IntelipostCotacaoSemVolumeResponse
     * @throws \Intelipost\IntelipostCotacaoException
     */
    public function CriarCotacaoPorVolume(\Intelipost\IntelipostModel\quote $req);
    
    /**
     * @param int $idCotacaoIntelipost
     * @return \Intelipost\Response\IntelipostCotacaoSemVolumeResponse
     */    
    public function ConsultarUmaCotacao($idCotacaoIntelipost); 
    
    /**
     * @param Arguments\CalcularDataDeEntregaArgs $args
     * @return \Intelipost\Response\IntelipostCalcularDataEntregaResponse
     */
    public function CalcularDataDeEntrega(Arguments\CalcularDataDeEntregaArgs $args); 
    
    /**
     * @param Arguments\CalcularDataDeEntregaArgs $args
     * @return \Intelipost\Response\IntelipostCalcularDataEntregaResponse
     */
    public function CotacaoContingencia($cepDestino,$peso,$valorNotaFiscal);
    
}
