import { Injectable, NotFoundException, BadRequestException } from '@nestjs/common';
import { InjectRepository } from '@nestjs/typeorm';
import { Repository, DataSource } from 'typeorm';
import { Book } from './entities/book.entity';
import { Copy } from './entities/copy.entity';
import { Loan } from './entities/loan.entity';
import { CreateLoanDto } from './dto/create-loan.dto';

@Injectable()
export class LibraryService {
  constructor(
    @InjectRepository(Book) private books: Repository<Book>,
    @InjectRepository(Copy) private copies: Repository<Copy>,
    @InjectRepository(Loan) private loans: Repository<Loan>,
    private dataSource: DataSource,
  ) {}

  async getBooks() {
    return this.books.find({ order: { id: 'DESC' } });
  }

  async getBookDetail(id: number) {
    const book = await this.books.findOne({ where: { id } });
    if (!book) throw new NotFoundException('Book not found');

    const total = await this.copies.count({ where: { book_id: id } });
    const available = await this.copies.count({ where: { book_id: id, status: 'AVAILABLE' } });

    return { ...book, stock: { total, available } };
  }

  async createLoan(dto: CreateLoanDto) {
    const user_id = Number(dto.user_id);
    const book_id = Number(dto.book_id);
    const days = Number(dto.days || 7);

    if (!user_id || !book_id) throw new BadRequestException('user_id and book_id required');

    return this.dataSource.transaction(async (trx) => {
      const copy = await trx.getRepository(Copy).findOne({
        where: { book_id, status: 'AVAILABLE' },
        order: { id: 'ASC' },
        lock: { mode: 'pessimistic_write' },
      });

      if (!copy) {
        // sederhana: kalau habis, kasih message (reservations bisa kamu tambah nanti)
        return { message: 'Stok habis. Tidak ada eksemplar tersedia.' };
      }

      await trx.getRepository(Copy).update({ id: copy.id }, { status: 'LOANED' });

      const due = new Date();
      due.setDate(due.getDate() + days);

      const loan = trx.getRepository(Loan).create({
        user_id,
        copy_id: copy.id,
        due_date: due,
        status: 'ACTIVE',
      });

      const saved = await trx.getRepository(Loan).save(loan);

      return { message: 'Peminjaman berhasil', loan: saved };
    });
  }

  async getLoansByUser(userId: number) {
    if (!userId) throw new BadRequestException('user_id required');
    return this.loans.find({ where: { user_id: userId }, order: { id: 'DESC' } });
  }

  async returnLoan(loanId: number) {
    return this.dataSource.transaction(async (trx) => {
      const loan = await trx.getRepository(Loan).findOne({ where: { id: loanId } });
      if (!loan) throw new NotFoundException('Loan not found');
      if (loan.status !== 'ACTIVE') throw new BadRequestException('Loan already closed');

      await trx.getRepository(Loan).update(
        { id: loanId },
        { status: 'RETURNED', return_date: new Date() },
      );

      await trx.getRepository(Copy).update({ id: loan.copy_id }, { status: 'AVAILABLE' });

      return { message: 'Pengembalian berhasil' };
    });
  }
}
