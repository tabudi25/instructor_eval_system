<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration - Instructor Evaluation System</title>
    <link rel="stylesheet" href="{{ asset('css/evaluate.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #800020, #8B0000);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            position: relative;
            overflow-y: auto;
            overflow-x: hidden;
        }

        /* Custom Scrollbar Styling */
        body::-webkit-scrollbar {
            width: 12px;
        }

        body::-webkit-scrollbar-track {
            background: rgba(128, 0, 32, 0.1);
            border-radius: 10px;
        }

        body::-webkit-scrollbar-thumb {
            background: rgba(128, 0, 32, 0.6);
            border-radius: 10px;
            border: 2px solid rgba(128, 0, 32, 0.1);
        }

        body::-webkit-scrollbar-thumb:hover {
            background: rgba(128, 0, 32, 0.8);
        }

        /* Firefox Scrollbar */
        body {
            scrollbar-width: thin;
            scrollbar-color: rgba(128, 0, 32, 0.6) rgba(128, 0, 32, 0.1);
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('{{ asset("SPC.jpg") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0.1;
            z-index: 0;
        }

        header {
            position: absolute;
            top: 20px;
            left: 40px;
            z-index: 2;
        }

        header h2 {
            color: white;
            font-weight: 600;
        }

        form {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.98);
            padding: 50px 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            max-width: 450px;
            width: 100%;
            min-height: fit-content;
            margin: 40px auto;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        form h2 {
            text-align: center;
            font-size: 28px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 30px;
        }

        form label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #2d3748;
            margin-bottom: 8px;
        }

        form input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
            color: #2d3748;
            transition: all 0.3s ease;
            background: #f7fafc;
            margin-bottom: 20px;
        }

        form input:focus {
            outline: none;
            border-color: #800020;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(128, 0, 32, 0.1);
        }

        form button {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #800020, #8B0000);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            box-shadow: 0 4px 15px rgba(128, 0, 32, 0.4);
        }

        form button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(128, 0, 32, 0.5);
        }

        form p {
            color: #c53030;
            font-size: 14px;
            margin-top: -15px;
            margin-bottom: 15px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            font-size: 16px;
            z-index: 1;
        }

        .course-select {
            width: 100%;
            padding: 14px 16px 14px 48px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
            color: #2d3748;
            background: #f7fafc;
            appearance: none;
            cursor: pointer;
            transition: all 0.3s ease;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%232d3748' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            padding-right: 40px;
            margin-bottom: 20px;
        }

        .course-select:focus {
            outline: none;
            border-color: #800020;
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(128, 0, 32, 0.1);
        }

        .course-select:hover {
            border-color: #cbd5e0;
        }

        .year-select {
            width: 100%;
            padding: 14px 16px 14px 48px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
            color: #2d3748;
            background: #f7fafc;
            appearance: none;
            cursor: pointer;
            transition: all 0.3s ease;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%232d3748' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            padding-right: 40px;
            margin-bottom: 20px;
        }

        .year-select:focus {
            outline: none;
            border-color: #800020;
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(128, 0, 32, 0.1);
        }

        .year-select:hover {
            border-color: #cbd5e0;
        }

        @media (max-width: 480px) {
            form {
                padding: 40px 30px;
            }

            header {
                left: 20px;
                top: 15px;
            }
        }
    </style>
</head>
<body>
<header>
    <h2>InstructorEval</h2>
</header>

<form method="POST" action="{{ route('register.post') }}">
    @csrf
    <h2>Student Sign Up</h2>

    <label for="name">Full Name</label>
    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
    @error('name')
        <p style="color:red;">{{ $message }}</p>
    @enderror

    <label for="email">Email</label>
    <input id="email" type="email" name="email" value="{{ old('email') }}" required>
    @error('email')
        <p style="color:red;">{{ $message }}</p>
    @enderror

    <label for="password">Password</label>
    <input id="password" type="password" name="password" required>
    @error('password')
        <p style="color:red;">{{ $message }}</p>
    @enderror

    <label for="password_confirmation">Confirm Password</label>
    <input id="password_confirmation" type="password" name="password_confirmation" required>

    <label for="course_id">Select Your Course <span style="color: #c53030;">*</span></label>
    <div class="input-wrapper">
        <i class="fas fa-graduation-cap"></i>
        <select 
            id="course_id" 
            name="course_id" 
            class="course-select"
            required
        >
            <option value="">-- Select Course --</option>
            @if(isset($courses) && $courses->count() > 0)
                @foreach($courses as $course)
                    <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                        {{ $course->code }} - {{ $course->name }}
                    </option>
                @endforeach
            @endif
        </select>
    </div>
    @error('course_id')
        <p style="color:red;">{{ $message }}</p>
    @enderror

    <label for="year_level">Year Level <span style="color: #c53030;">*</span></label>
    <div class="input-wrapper">
        <i class="fas fa-calendar-alt"></i>
        <select 
            id="year_level" 
            name="year_level" 
            class="year-select"
            required
        >
            <option value="">-- Select Year Level --</option>
            <option value="1" {{ old('year_level') == '1' ? 'selected' : '' }}>1st Year</option>
            <option value="2" {{ old('year_level') == '2' ? 'selected' : '' }}>2nd Year</option>
            <option value="3" {{ old('year_level') == '3' ? 'selected' : '' }}>3rd Year</option>
            <option value="4" {{ old('year_level') == '4' ? 'selected' : '' }}>4th Year</option>
        </select>
    </div>
    @error('year_level')
        <p style="color:red;">{{ $message }}</p>
    @enderror

    <button type="submit">Register as Student</button>
</form>
</body>
</html>


