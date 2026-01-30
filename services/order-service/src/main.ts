import { NestFactory } from '@nestjs/core';
import { AppModule } from './app.module';

async function bootstrap() {
  const app = await NestFactory.create(AppModule);

  const port = Number(process.env.PORT) || 3002;
  await app.listen(3002, '0.0.0.0');
  console.log(`Order Service listening on ${port}`);
}
bootstrap();
