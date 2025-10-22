<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * VendasFixture
 */
class VendasFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'fruta_id' => 1,
                'valor' => 'Lorem ipsum dolor sit amet',
                'quantidades' => 1,
                'desconto_id' => 1,
                'created' => 1666108916,
                'user_id' => 1,
            ],
        ];
        parent::init();
    }
}
