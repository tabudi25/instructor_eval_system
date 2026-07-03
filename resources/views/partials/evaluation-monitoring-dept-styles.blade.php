        /* Evaluation Monitoring — department progress (reference layout, system colors) */
        .eval-monitor-dept-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-bottom: 28px;
        }
        .eval-monitor-dept-row {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: nowrap;
            background: #e8eaef;
            border-radius: 16px;
            padding: 14px 18px;
            border: 1px solid rgba(128, 0, 32, 0.08);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }
        .eval-monitor-dept-label {
            flex: 0 0 240px;
            width: 240px;
            min-width: 240px;
            max-width: 240px;
            overflow: hidden;
        }
        .eval-monitor-dept-code {
            display: block;
            font-weight: 700;
            font-size: 16px;
            color: #333;
            letter-spacing: 0.02em;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .eval-monitor-dept-name {
            display: block;
            font-size: 12px;
            color: #666;
            margin-top: 2px;
            max-width: 100%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .eval-monitor-dept-track-wrap {
            flex: 1 1 0;
            min-width: 0;
            width: 0;
        }
        .eval-monitor-dept-track {
            position: relative;
            height: 38px;
            background: #fff;
            border-radius: 999px;
            border: 1px solid #dcdce0;
            overflow: hidden;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.06);
        }
        .eval-monitor-dept-fill {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, #800020 0%, #a02840 100%);
            transition: width 0.45s ease;
            box-shadow: 2px 0 8px rgba(128, 0, 32, 0.25);
        }
        .eval-monitor-dept-pct {
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            bottom: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            color: #333;
            text-shadow: 0 0 4px #fff, 0 0 8px #fff, 0 0 12px #fff;
            pointer-events: none;
        }
        .eval-monitor-dept-meta {
            display: block;
            font-size: 11px;
            color: #888;
            margin-top: 6px;
            text-align: right;
        }

        @media (max-width: 640px) {
            .eval-monitor-dept-row {
                flex-wrap: wrap;
            }
            .eval-monitor-dept-label {
                flex: 1 1 100%;
                width: 100%;
                min-width: 0;
                max-width: none;
            }
            .eval-monitor-dept-track-wrap {
                flex: 1 1 100%;
                width: 100%;
                min-width: 0;
            }
        }
