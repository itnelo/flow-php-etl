<?php

declare(strict_types=1);

namespace Flow\ETL\Config\Telemetry;

final class TelemetryAttributes
{
    public const ATTR_DATAFRAME_NAME = 'dataframe.name';

    public const ATTR_LOADER_DESTINATION_URI = 'destination.uri';

    public const ATTR_LOADING_ROWS = 'loading.rows';

    public const ATTR_TRANSFORMATION_INPUT_ROWS = 'transformation.input_rows';

    public const ATTR_TRANSFORMATION_OUTPUT_ROWS = 'transformation.output_rows';
}
