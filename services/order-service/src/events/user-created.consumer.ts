import { Injectable } from '@nestjs/common';
import { RabbitSubscribe } from '@golevelup/nestjs-rabbitmq';

@Injectable()
export class UserCreatedConsumer {
  @RabbitSubscribe({
    exchange: 'app.exchange',
    routingKey: 'user.created',
    queue: 'order.user.created',
  })
  handle(msg: any) {
    console.log('✅ Order Service menerima event:', msg);
  }
}
