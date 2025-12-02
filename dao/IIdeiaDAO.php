<?php

/**
 * IIdeiaDAO - Interface para operações de Ideia
 * Define os métodos que devem ser implementados
 */
interface IIdeiaDAO
{
    /**
     * Lista todas as ideias
     * @param int $usuarioId ID do usuário
     * @return array
     */
    public function listar($usuarioId);

    /**
     * Busca uma ideia por ID
     * @param int $id ID da ideia
     * @param int $usuarioId ID do usuário
     * @return array|null
     */
    public function buscarPorId($id, $usuarioId);

    /**
     * Cria uma nova ideia
     * @param array $dados Dados da ideia
     * @return int ID da ideia criada
     */
    public function criar($dados);

    /**
     * Atualiza uma ideia
     * @param int $id ID da ideia
     * @param array $dados Dados para atualizar
     * @param int $usuarioId ID do usuário
     * @return bool
     */
    public function atualizar($id, $dados, $usuarioId);

    /**
     * Exclui uma ideia
     * @param int $id ID da ideia
     * @param int $usuarioId ID do usuário
     * @return bool
     */
    public function excluir($id, $usuarioId);
}
