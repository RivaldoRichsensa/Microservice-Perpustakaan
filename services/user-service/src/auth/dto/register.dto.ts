import {
  IsEmail,
  IsOptional,
  IsString,
  MinLength,
  Matches,
  MaxLength,
} from 'class-validator';

export class RegisterDto {
  @IsEmail()
  email: string;

  @IsString()
  @MinLength(6)
  password: string;

  @IsOptional()
  @IsString()
  @MaxLength(80)
  name?: string;

  // NIM biasanya angka, tapi beberapa kampus ada format campuran.
  // Ini versi aman: boleh angka + huruf + strip
  @IsOptional()
  @IsString()
  @MaxLength(30)
  @Matches(/^[A-Za-z0-9-]+$/, {
    message: 'nim hanya boleh huruf/angka/dash (-)',
  })
  nim?: string;

  @IsOptional()
  @IsString()
  @MaxLength(80)
  prodi?: string;
}
