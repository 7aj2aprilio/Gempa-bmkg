@extends('layouts.app')

@section('content')
  <h3 class="mb-4 fw-bold text-center text-dark">Gempa Terkini (BMKG)</h3>

  @if(!empty($latest))

    <div class="card shadow-sm mb-5 p-4">
      <div class="row g-4 align-items-center justify-content-center text-center">

        <div class="col-md-5">
          @if(!empty($latest['Shakemap']))
            <img src="https://data.bmkg.go.id/DataMKG/TEWS/{{ $latest['Shakemap'] }}"
                 class="img-fluid rounded border shadow-sm" alt="Peta Guncangan">
          @else
            <div class="text-muted">Tidak ada peta guncangan.</div>
          @endif
        </div>


        <div class="col-md-7">
          <h3 class="fw-bold mb-3 text-primary text-start">
            {{ $latest['Magnitude'] ?? '?' }} M — {{ $latest['Wilayah'] ?? '-' }}
          </h3>

          <ul class="list-unstyled fs-4 text-start">
            <li><strong>Tanggal:</strong> {{ $latest['Tanggal'] ?? '-' }}</li>
            <li><strong>Jam:</strong> {{ $latest['Jam'] ?? '-' }}</li>
            <li><strong>Kedalaman:</strong> {{ $latest['Kedalaman'] ?? '-' }}</li>
            <li><strong>Koordinat:</strong> {{ $latest['Coordinates'] ?? '-' }}</li>
            <li><strong>Potensi:</strong> {{ $latest['Potensi'] ?? '-' }}</li>
          </ul>
        </div>
      </div>
    </div>
  @else
    <div class="alert alert-warning text-center">Tidak ada data gempa terkini.</div>
  @endif
<!--search-->
  <div class="mt-5">
    <h3 class="fw-bold mb-4 text-center text-primary">Pencarian Data Gempa</h3>

    <form method="GET" action="{{ route('gempa.index') }}" class="row g-3 mb-4 justify-content-center">
      <div class="col-md-3">
        <label class="form-label">Wilayah</label>
        <input type="text" class="form-control" name="keyword" value="{{ $keyword ?? '' }}" placeholder="Contoh: Jawa Timur">
      </div>
      <div class="col-md-2">
        <label class="form-label">Magnitudo Minimum</label>
        <input type="number" step="0.1" class="form-control" name="minMag" value="{{ $minMag ?? '' }}">
      </div>
      <div class="col-md-2">
        <label class="form-label">Magnitudo Maksimum</label>
        <input type="number" step="0.1" class="form-control" name="maxMag" value="{{ $maxMag ?? '' }}">
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button type="submit" class="btn btn-primary w-100">Cari</button>
      </div>
    </form>

    @if(isset($results))
      @if(count($results) > 0)
        <div class="table-responsive shadow-sm rounded">
          <table class="table table-bordered table-striped">
            <thead class="table-primary">
              <tr class="text-center align-middle">
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Magnitudo</th>
                <th>Kedalaman</th>
                <th>Wilayah</th>
                <th>Potensi</th>
              </tr>
            </thead>
            <tbody>
              @foreach($results as $gempa)
                <tr>
                  <td>{{ $gempa['Tanggal'] }}</td>
                  <td>{{ $gempa['Jam'] }}</td>
                  <td>{{ $gempa['Magnitude'] }}</td>
                  <td>{{ $gempa['Kedalaman'] }}</td>
                  <td>{{ $gempa['Wilayah'] }}</td>
                  <td>{{ $gempa['Potensi'] ?? '-' }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @else
        <div class="alert alert-info mt-3 text-center">Tidak ada data sesuai pencarian.</div>
      @endif
    @endif
  </div>
@endsection
