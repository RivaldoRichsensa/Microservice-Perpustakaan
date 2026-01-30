import {
  Entity,
  PrimaryGeneratedColumn,
  Column,
  ManyToOne,
  JoinColumn,
  Index,
} from 'typeorm';

import { Book } from './book.entity';

export type CopyStatus = 'AVAILABLE' | 'LOANED' | 'LOST' | 'MAINTENANCE';

@Entity({ name: 'copies' })
export class Copy {
  @PrimaryGeneratedColumn()
  id: number;

  @Index()
  @Column()
  book_id: number;

  @ManyToOne(() => Book, (b) => b.copies, { onDelete: 'CASCADE' })
  @JoinColumn({ name: 'book_id' })
  book: Book;

  @Column({ nullable: true })
  barcode: string;

  @Column({ default: 'AVAILABLE' })
  status: CopyStatus;
}
