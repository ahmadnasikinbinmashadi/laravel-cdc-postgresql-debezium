<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Events\EmployeeDataReceived;
use Junges\Kafka\Contracts\KafkaConsumerMessage;
use Junges\Kafka\Facades\Kafka;

#[Signature('app:kafka-consumer')]
#[Description('Command description')]
class KafkaConsumer extends Command
{
    protected $signature = 'app:kafka-consume';
    protected $description = 'Consume messages from Kafka topics';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $consumer = Kafka::consumer(['employees'])
            ->withHandler(function (KafkaConsumerMessage $message) {
                event(new EmployeeDataReceived(json_encode($message->getBody())));
                $this->info('Received message: ' . json_encode($message->getBody()));
            })->build();

        $consumer->consume();
    }
}
