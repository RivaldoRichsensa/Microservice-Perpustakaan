import { Module } from '@nestjs/common';
import { TypeOrmModule } from '@nestjs/typeorm';
import { RabbitModule } from './rabbit/rabbit.module';
import { OrdersController } from './orders/orders.controller';
import { Order } from './orders/order.entity';
import { UserCreatedConsumer } from './events/user-created.consumer';
import { LibraryModule } from './library/library.module';

@Module({
  imports: [
    RabbitModule,
    LibraryModule,
    TypeOrmModule.forRoot({
      type: 'postgres',
      url: process.env.DATABASE_URL,
      autoLoadEntities: true,
      synchronize: true,
    }),

    TypeOrmModule.forFeature([Order]),
  ],
  controllers: [OrdersController],
  providers: [UserCreatedConsumer],
})
export class AppModule {}
