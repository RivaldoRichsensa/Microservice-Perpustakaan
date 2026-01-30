import { Entity, PrimaryGeneratedColumn, Column, ManyToOne, JoinColumn, Index } from 'typeorm';
import { Copy } from './copy.entity';

export type LoanStatus = 'ACTIVE' | 'RETURNED' | 'OVERDUE';

@Entity({ name: 'loans' })
export class Loan {
  @PrimaryGeneratedColumn()
  id: number;

  @Index()
  @Column()
  user_id: number;

  @Index()
  @Column()
  copy_id: number;

  @ManyToOne(() => Copy, { eager: true })
  @JoinColumn({ name: 'copy_id' })
  copy: Copy;

  @Column({ type: 'timestamptz', default: () => 'NOW()' })
  loan_date: Date;

  @Column({ type: 'timestamptz' })
  due_date: Date;

  @Column({ type: 'timestamptz', nullable: true })
  return_date: Date | null;

  @Column({ default: 'ACTIVE' })
  status: LoanStatus;
}
