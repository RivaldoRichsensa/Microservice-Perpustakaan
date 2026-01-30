import { Entity, PrimaryGeneratedColumn, Column, OneToMany } from 'typeorm';
import { Copy } from './copy.entity';

@Entity({ name: 'books' })
export class Book {
  @PrimaryGeneratedColumn()
  id: number;

  @Column({ nullable: true, unique: true })
  isbn: string;

  @Column()
  title: string;

  @Column({ nullable: true })
  author: string;

  @Column({ nullable: true })
  publisher: string;

  @Column({ nullable: true, type: 'int' })
  year: number;

  @Column({ nullable: true })
  category: string;

  @Column({ nullable: true, type: 'text' })
  cover_url: string;

  @Column({ nullable: true, type: 'text' })
  description: string;

  @OneToMany(() => Copy, (c) => c.book)
  copies: Copy[];
}
