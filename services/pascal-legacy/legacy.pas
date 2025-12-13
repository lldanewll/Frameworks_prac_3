program LegacyCSV;

{$mode objfpc}{$H+}

uses
  SysUtils, DateUtils, Unix;

function GetEnvDef(const name, def: string): string;
var v: string;
begin
  v := GetEnvironmentVariable(name);
  if v = '' then Exit(def) else Exit(v);
end;

function RandFloat(minV, maxV: Double): Double;
begin
  Result := minV + Random * (maxV - minV);
end;

procedure GenerateAndCopy();
var
  outDir, fn, fullpath, pghost, pgport, pguser, pgpass, pgdb, copyCmd: string;
  f: TextFile;
  ts: string;
begin
  outDir := GetEnvDef('CSV_OUT_DIR', '/data/csv');
  ts := FormatDateTime('yyyymmdd_hhnnss', Now);
  fn := 'telemetry_' + ts + '.csv';
  fullpath := IncludeTrailingPathDelimiter(outDir) + fn;

  // write CSV with proper formatting: timestamp, boolean, numeric, text
  AssignFile(f, fullpath);
  Rewrite(f);
  // Header
  Writeln(f, 'recorded_at,voltage,temp,is_active,source_file');
  // Data row: timestamp (ISO 8601), numeric, numeric, boolean (ИСТИНА/ЛОЖЬ), text
  var timestamp: string;
  timestamp := FormatDateTime('yyyy-mm-dd"T"hh:nn:ss"Z"', Now);
  var voltageVal: Double;
  voltageVal := RandFloat(3.2, 12.6);
  var tempVal: Double;
  tempVal := RandFloat(-50.0, 80.0);
  var isActive: Boolean;
  isActive := Random > 0.5; // random boolean
  var boolStr: string;
  if isActive then boolStr := 'ИСТИНА' else boolStr := 'ЛОЖЬ';
  Writeln(f, timestamp + ',' +
             FormatFloat('0.00', voltageVal) + ',' +
             FormatFloat('0.00', tempVal) + ',' +
             boolStr + ',' +
             fn);
  CloseFile(f);

  // COPY into Postgres
  pghost := GetEnvDef('PGHOST', 'db');
  pgport := GetEnvDef('PGPORT', '5432');
  pguser := GetEnvDef('PGUSER', 'monouser');
  pgpass := GetEnvDef('PGPASSWORD', 'monopass');
  pgdb   := GetEnvDef('PGDATABASE', 'monolith');

  // Use psql with COPY FROM PROGRAM for simplicity
  // Here we call psql reading from file using shell command
  copyCmd := 'PGPASSWORD=' + pgpass + ' psql "host=' + pghost + ' port=' + pgport + ' user=' + pguser + ' dbname=' + pgdb + '" ' +
             '-c "\copy telemetry_legacy(recorded_at, voltage, temp, is_active, source_file) FROM ''' + fullpath + ''' WITH (FORMAT csv, HEADER true)"';
  // Execute via shell using fpSystem from BaseUnix
  fpSystem(copyCmd);
end;

var period: Integer;
begin
  Randomize;
  period := StrToIntDef(GetEnvDef('GEN_PERIOD_SEC', '300'), 300);
  while True do
  begin
    try
      GenerateAndCopy();
    except
      on E: Exception do
        WriteLn('Legacy error: ', E.Message);
    end;
    Sleep(period * 1000);
  end;
end.
