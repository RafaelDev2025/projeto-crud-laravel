<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PessoaFactory extends Factory
{
    protected $model = \App\Models\Pessoa::class;

    public function definition()
    {
        return [
            'nome' => $this->faker->name(),
            'idade' => $this->faker->numberBetween(18, 100),
            'sexo' => $this->faker->randomElement(['m', 'f']),
            'cidade' => $this->faker->city(),
            'estado' => $this->faker->stateAbbr(),
            'cor' => $this->faker->randomElement(['branco','preto','pardo','amarelo','indigena','outra']),
            'cpf' => $this->faker->unique()->numerify('###.###.###-##'),
            'rg' => $this->faker->unique()->numerify('##.###.###-#'),
            'altura' => $this->faker->randomFloat(2, 1.50, 2.00),
            'peso' => $this->faker->numberBetween(50, 120),
        ];
    }
}
