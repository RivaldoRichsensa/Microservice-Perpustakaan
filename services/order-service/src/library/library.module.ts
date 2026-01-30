import { Module } from '@nestjs/common';
import { TypeOrmModule } from '@nestjs/typeorm';
import { LibraryController } from './library.controller';
import { LibraryService } from './library.service';
import { Book } from './entities/book.entity';
import { Copy } from './entities/copy.entity';
import { Loan } from './entities/loan.entity';

@Module({
  imports: [TypeOrmModule.forFeature([Book, Copy, Loan])],
  controllers: [LibraryController],
  providers: [LibraryService],
})
export class LibraryModule {}
