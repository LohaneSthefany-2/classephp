<php>
    class funcionario
    {
        protected string $nome;
        protected float $salariobase;
        public function __construct(string $nome, float $salariobase)
        {
            $this->nome = $nome;
            $this->salariobase = $salariobase;
        }
    }
</php>