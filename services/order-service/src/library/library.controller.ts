import {
  Controller,
  Get,
  Post,
  Param,
  Query,
  Body,
} from '@nestjs/common';
import { LibraryService } from './library.service';
import { CreateLoanDto } from './dto/create-loan.dto';

@Controller('library')
export class LibraryController {
  constructor(private readonly libraryService: LibraryService) {}

  // GET /library/books
  @Get('books')
  getBooks() {
    return this.libraryService.getBooks();
  }

  // GET /library/books/:id
  @Get('books/:id')
  getBookDetail(@Param('id') id: number) {
    return this.libraryService.getBookDetail(Number(id));
  }

  // POST /library/loans
  @Post('loans')
  createLoan(@Body() dto: CreateLoanDto) {
    return this.libraryService.createLoan(dto);
  }

  // GET /library/loans/me?user_id=1
  @Get('loans/me')
  getMyLoans(@Query('user_id') userId: number) {
    return this.libraryService.getLoansByUser(Number(userId));
  }

  // POST /library/loans/:id/return
  @Post('loans/:id/return')
  returnLoan(@Param('id') id: number) {
    return this.libraryService.returnLoan(Number(id));
  }
}
